<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AdminFinanceController extends Controller
{
    public function index(Request $request)
    {
        $selectedMonth = $request->input('month', Carbon::now()->format('Y-m'));

        $query = Payment::with(['booking.service', 'booking.barber'])
            ->latest();

        if (!empty($selectedMonth) && preg_match('/^\d{4}-\d{2}$/', $selectedMonth)) {
            [$year, $month] = explode('-', $selectedMonth);
            $query->whereYear('created_at', $year)
                  ->whereMonth('created_at', $month);
        }

        $transactions = $query->get();

        $paidStatuses = ['paid', 'settlement', 'capture'];

        $pendapatanKotor = $transactions
            ->whereIn('status', array_merge($paidStatuses, ['refunded']))
            ->sum('amount');

        $menungguPembayaran = $transactions
            ->where('status', 'pending')
            ->sum('amount');

        $totalRefund = $transactions
            ->where('status', 'refunded')
            ->sum('amount');

        $pendapatanBersih = $pendapatanKotor - $totalRefund;

        $refundRequests = $transactions->filter(function ($payment) use ($paidStatuses) {
            if ($payment->status === 'refunded') {
                return true;
            }

            $bookingStatus = $payment->booking?->status;
            return in_array($payment->status, $paidStatuses)
                && in_array($bookingStatus, ['cancelled', 'rejected']);
        })->values();

        $pendingRefundCount = $refundRequests->where('status', '!=', 'refunded')->count();

        return view('Admin.finances.index', compact(
            'selectedMonth',
            'transactions',
            'refundRequests',
            'pendingRefundCount',
            'pendapatanKotor',
            'menungguPembayaran',
            'totalRefund',
            'pendapatanBersih'
        ));
    }

    public function update(Request $request, int|string $id)
    {
        $payment = Payment::findOrFail($id);

        $request->validate([
            'payment_proof' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        if ($request->hasFile('payment_proof')) {
            $path = $request->file('payment_proof')->store('refunds', 'public');
            $payment->payment_proof = $path;
        }

        $payment->status = 'refunded';
        $payment->save();

        return back()->with(
            'success',
            'Pengembalian dana untuk booking #CB-' . str_pad($payment->booking_id, 4, '0', STR_PAD_LEFT) . ' berhasil diproses.'
        );
    }
}