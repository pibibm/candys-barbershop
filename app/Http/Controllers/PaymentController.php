<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Booking;
use App\Models\Payment;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;

class PaymentController extends Controller
{
    public function __construct()
    {
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = config('midtrans.is_sanitized');
        Config::$is3ds = config('midtrans.is_3ds');
    }

    // =====================================
    // MEMBUAT SNAP TOKEN
    // =====================================

    public function createSnapToken(Request $request, Booking $booking)
    {
        if (!Auth::check()) {
            return response()->json([
                'message' => 'Silakan login terlebih dahulu.'
            ], 401);
        }

        if ((int) $booking->user_id !== (int) Auth::id()) {
            abort(403);
        }

        if (in_array($booking->status, [
            Booking::STATUS_CONFIRMED,
            Booking::STATUS_CANCELLED,
            Booking::STATUS_REJECTED,
        ])) {
            return response()->json([
                'message' => 'Booking ini tidak dapat melakukan pembayaran.'
            ], 409);
        }

        $booking->load(['service', 'user']);

        if (!$booking->service || !$booking->user) {
            return response()->json([
                'message' => 'Data booking tidak lengkap.'
            ], 422);
        }

        $amount = (int) round((float) $booking->service->price);

        if ($amount <= 0) {
            return response()->json([
                'message' => 'Harga layanan tidak valid.'
            ], 422);
        }

        $payment = Payment::firstOrNew([
            'booking_id' => $booking->id,
        ]);

        if ($payment->status === 'paid') {
            return response()->json([
                'message' => 'Pembayaran booking ini sudah berhasil.'
            ], 409);
        }

        // Jika transaksi sebelumnya gagal,
        // buat Order ID baru untuk percobaan berikutnya.
        if ($payment->status === 'failed') {
            $payment->order_id = 'CB-' . Str::uuid();
            $payment->snap_token = null;
        }

        // Gunakan token lama jika transaksi masih pending.
        if (
            $payment->status === 'pending' &&
            $payment->order_id &&
            $payment->snap_token
        ) {
            return response()->json([
                'snap_token' => $payment->snap_token,
            ]);
        }

        if (!$payment->order_id) {
            $payment->order_id = 'CB-' . Str::uuid();
        }

        $params = [
            'transaction_details' => [
                'order_id' => $payment->order_id,
                'gross_amount' => $amount,
            ],

            'item_details' => [
                [
                    'id' => (string) $booking->service->id,
                    'price' => $amount,
                    'quantity' => 1,
                    'name' => substr($booking->service->name, 0, 50),
                ],
            ],

            'customer_details' => [
                'first_name' => $booking->customer_name,
                'email' => $booking->user->email,
            ],

            'enabled_payments' => ['other_qris'],
        ];

        try {
            $snapToken = Snap::getSnapToken($params);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Gagal membuat transaksi. Silakan coba kembali.'
            ], 502);
        }

        $payment->payment_method = 'QRIS';
        $payment->amount = $amount;
        $payment->snap_token = $snapToken;
        $payment->status = 'pending';
        $payment->save();

        return response()->json([
            'snap_token' => $snapToken,
        ]);
    }

    // =====================================
    // NOTIFIKASI MIDTRANS (WEBHOOK)
    // =====================================

    public function notification(Request $request)
    {
        $orderId = $request->input('order_id');
        $statusCode = $request->input('status_code');
        $grossAmount = $request->input('gross_amount');
        $signatureKey = $request->input('signature_key');

        if (
            !is_string($orderId) ||
            !is_string((string) $statusCode) ||
            !is_string($grossAmount) ||
            !is_string($signatureKey) ||
            $orderId === '' ||
            $grossAmount === '' ||
            $signatureKey === ''
        ) {
            return response()->json([
                'message' => 'Data notifikasi tidak lengkap.'
            ], 400);
        }

        $statusCode = (string) $statusCode;

        $signatureSecret = config('midtrans.signature_secret');

        if (!$signatureSecret) {
            return response()->json([
                'message' => 'Signature Secret belum dikonfigurasi.'
            ], 500);
        }

        $expectedSignature = hash(
            'sha512',
            $orderId . $statusCode . $grossAmount . $signatureSecret
        );

        if (!hash_equals($expectedSignature, $signatureKey)) {
            return response()->json([
                'message' => 'Signature tidak valid.'
            ], 403);
        }

        $payment = Payment::where('order_id', $orderId)->first();

        if (!$payment) {
            return response()->json([
                'message' => 'Pembayaran tidak ditemukan.'
            ], 404);
        }

        // Ambil status transaksi langsung dari Midtrans.
        try {
            $status = Transaction::status($orderId);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Gagal mengambil status transaksi dari Midtrans.'
            ], 500);
        }

        if (
            ($status->order_id ?? null) !== $orderId ||
            !$this->amountMatches($status->gross_amount ?? null, $payment->amount)
        ) {
            return response()->json([
                'message' => 'Data transaksi tidak sesuai.'
            ], 422);
        }

        DB::transaction(function () use ($payment, $status) {

            $lockedPayment = Payment::whereKey($payment->id)
                ->lockForUpdate()
                ->first();

            if (!$lockedPayment) {
                return;
            }

            $booking = Booking::whereKey($lockedPayment->booking_id)
                ->lockForUpdate()
                ->first();

            if (!$booking) {
                return;
            }

            $this->syncTransactionStatus(
                $lockedPayment,
                $booking,
                $status
            );
        });

        return response()->json([
            'message' => 'Notifikasi berhasil diproses.'
        ]);
    }

    // =====================================
    // MEMERIKSA STATUS PEMBAYARAN
    // =====================================

    public function checkPayment(Booking $booking)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        if ((int) $booking->user_id !== (int) Auth::id()) {
            abort(403);
        }

        $payment = Payment::where('booking_id', $booking->id)->first();

        if (!$payment || !$payment->order_id) {
            return back()->with(
                'error',
                'Data pembayaran tidak ditemukan.'
            );
        }

        try {
            $status = Transaction::status($payment->order_id);
        } catch (\Throwable $e) {
            return back()->with(
                'error',
                'Gagal mengambil status pembayaran dari Midtrans.'
            );
        }

        if (
            ($status->order_id ?? null) !== $payment->order_id ||
            !$this->amountMatches($status->gross_amount ?? null, $payment->amount)
        ) {
            return back()->with(
                'error',
                'Data transaksi tidak sesuai.'
            );
        }

        DB::transaction(function () use ($payment, $status) {

            $lockedPayment = Payment::whereKey($payment->id)
                ->lockForUpdate()
                ->first();

            if (!$lockedPayment) {
                return;
            }

            $booking = Booking::whereKey($lockedPayment->booking_id)
                ->lockForUpdate()
                ->first();

            if (!$booking) {
                return;
            }

            $this->syncTransactionStatus(
                $lockedPayment,
                $booking,
                $status
            );
        });

        return back()->with(
            'success',
            'Status pembayaran berhasil diperiksa.'
        );
    }

    // =====================================
    // MENYAMAKAN STATUS PAYMENT DAN BOOKING
    // =====================================

    private function syncTransactionStatus(
        Payment $payment,
        Booking $booking,
        $status
    ) {
        $transactionStatus = $status->transaction_status ?? null;

        $berhasilDibayar =
            $transactionStatus === 'settlement' ||
            (
                $transactionStatus === 'capture' &&
                ($status->fraud_status ?? null) === 'accept'
            );

        // Status paid bersifat final.
        if ($payment->status !== 'paid') {

            if ($berhasilDibayar) {

                $payment->status = 'paid';
                $payment->paid_at = $payment->paid_at ?? now();

                $booking->status = Booking::STATUS_CONFIRMED;
                $booking->save();

            } elseif ($transactionStatus === 'pending') {

                $payment->status = 'pending';

            } elseif (in_array($transactionStatus, [
                'deny',
                'cancel',
                'expire',
            ])) {

                $payment->status = 'failed';
            }
        }

        $payment->transaction_id = $status->transaction_id ?? null;
        $payment->payment_type = $status->payment_type ?? null;
        $payment->save();
    }

    // =====================================
    // MEMBANDINGKAN NOMINAL PEMBAYARAN
    // =====================================

    private function amountMatches($midtransAmount, $databaseAmount)
    {
        if (!is_numeric($midtransAmount) || !is_numeric($databaseAmount)) {
            return false;
        }

        return number_format((float) $midtransAmount, 2, '.', '') ===
            number_format((float) $databaseAmount, 2, '.', '');
    }
}
