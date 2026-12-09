<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index(Request $request)
    {
        $tanggal =$request->input('date', Carbon::now('Asia/Makassar')->toDateString());

        $totalReservasi = DB::table('bookings')
            ->whereDate('booking_date', $tanggal)
            ->whereNotIn('status', ['cancelled', 'rejected'])
            ->count();

        $menungguKonfirmasi = DB::table('bookings')
            ->where('status', 'pending')
            ->count();

        $grossPendapatan = DB::table('bookings')
            ->join('services', 'bookings.service_id', '=', 'services.id')
            ->whereDate('bookings.booking_date', $tanggal)
            ->whereNotIn('bookings.status', ['cancelled', 'rejected'])
            ->sum('services.price');

        $barberStats = DB::table('barbers')
            ->leftJoin('bookings', function ($join) use ($tanggal) {$join->on('barbers.id', '=', 'bookings.barber_id')
                     ->whereDate('bookings.booking_date', '=', $tanggal)
                     ->whereNotIn('bookings.status', ['cancelled', 'rejected']);
            })
            ->leftJoin('services', 'bookings.service_id', '=', 'services.id')
            ->select(
                'barbers.id',
                'barbers.name',
                DB::raw('COUNT(bookings.id) as total_slot'),
                DB::raw('COALESCE(SUM(services.price), 0) as omzet')
            )
            ->groupBy('barbers.id', 'barbers.name')
            ->orderBy('barbers.name')
            ->get();

        $bookingTerdekat = DB::table('bookings')
            ->join('barbers', 'bookings.barber_id', '=', 'barbers.id')
            ->join('services', 'bookings.service_id', '=', 'services.id')
            ->whereDate('bookings.booking_date', $tanggal)
            ->select(
                'bookings.*',
                'bookings.customer_name',
                'barbers.name as barber_name',
                'services.name as service_name',
                'services.price as total_price'
            )
            ->orderBy('bookings.booking_time', 'asc')
            ->get();

        return view('Admin.dashboard', compact(
            'tanggal',
            'totalReservasi',
            'menungguKonfirmasi',
            'grossPendapatan',
            'barberStats',
            'bookingTerdekat'
        ));
    }

    public function updateStatus(Request $request, int$id)
    {
        $validated =$request->validate([
            'status' => 'required|in:pending,confirmed,cancelled,rejected',
        ]);

        DB::table('bookings')
            ->where('id', $id)
            ->update(['status' => $validated['status']]);

        return back()->with('success', "Status booking #CB-" . str_pad($id, 4, '0', STR_PAD_LEFT) . " berhasil diperbarui.");
    }
}