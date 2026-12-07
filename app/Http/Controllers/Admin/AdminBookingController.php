<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminBookingController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('bookings')
            ->join('barbers', 'bookings.barber_id', '=', 'barbers.id')
            ->join('services', 'bookings.service_id', '=', 'services.id')
            ->leftJoin('payments', 'bookings.id', '=', 'payments.booking_id')
            ->select(
                'bookings.*',
                'barbers.name as barber_name',
                'services.name as service_name',
                'services.price as service_price',
                'payments.payment_method',
                'payments.status as payment_status',
                'payments.order_id',
                'payments.transaction_id',
                'payments.payment_type'
            );

        if ($request->filled('date')) {
            $query->whereDate('bookings.booking_date', $request->date);
        }

        if ($request->filled('status')) {
            $query->where('bookings.status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('bookings.customer_name', 'like', "%{$search}%")
                    ->orWhere('barbers.name', 'like', "%{$search}%")
                    ->orWhere('bookings.id', 'like', "%{$search}%");
            });
        }

        $bookings = $query
            ->orderBy('bookings.booking_date', 'desc')
            ->orderBy('bookings.booking_time', 'asc')
            ->paginate(10)
            ->withQueryString();

        return view('Admin.bookings.index', compact('bookings'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled,rejected',
        ]);

        DB::table('bookings')
            ->where('id', $id)
            ->update([
                'status' => $request->status,
                'updated_at' => now(),
            ]);

        return back()->with(
            'success',
            "Status booking #CB-" .
            str_pad($id, 4, '0', STR_PAD_LEFT) .
            " berhasil diperbarui."
        );
    }
}
