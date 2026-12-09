<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Http\Request;

class AdminCustomerController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search', ''));
        $type   = $request->input('type', 'all');

        $users = User::with(['bookings' => function ($q) {
            $q->with(['service', 'barber'])
              ->orderBy('booking_date', 'desc')
              ->orderBy('booking_time', 'desc');
        }])->get();

        $customerList = collect();

        foreach ($users as $user) {
            $latestBooking = $user->bookings->first();

            $customerList->push([
                'key'          => 'user_' . $user->id,
                'name'         => $user->name,
                'email'        => $user->email,
                'type'         => 'Member',
                'total'        => $user->bookings->count(),
                'last_service' => $latestBooking?->service?->name ?? '-',
                'last_date'    => $latestBooking?->booking_date,
                'bookings'     => $user->bookings,
            ]);
        }

        $guestBookings = Booking::with(['service', 'barber'])
            ->whereNull('user_id')
            ->orderBy('booking_date', 'desc')
            ->orderBy('booking_time', 'desc')
            ->get()
            ->groupBy('customer_name');

        foreach ($guestBookings as $customerName => $bookings) {
            $latestBooking = $bookings->first();

            $customerList->push([
                'key'          => 'guest_' . md5($customerName),
                'name'         => $customerName,
                'email'        => '-',
                'type'         => 'Guest',
                'total'        => $bookings->count(),
                'last_service' => $latestBooking?->service?->name ?? '-',
                'last_date'    => $latestBooking?->booking_date,
                'bookings'     => $bookings,
            ]);
        }

        $totalPelanggan   = $customerList->count();
        $memberTerdaftar  = $customerList->where('type', 'Member')->count();
        $repeatCount      = $customerList->where('total', '>', 1)->count();
        $repeatPercentage = $totalPelanggan > 0
            ? round(($repeatCount / $totalPelanggan) * 100)
            : 0;

        $filteredCustomers = $customerList
            ->when($type === 'member', fn ($c) => $c->where('type', 'Member'))
            ->when($type === 'guest', fn ($c) => $c->where('type', 'Guest'))
            ->when($search !== '', function ($c) use ($search) {
                $needle = mb_strtolower($search);
                return $c->filter(function ($item) use ($needle) {
                    return str_contains(mb_strtolower($item['name']), $needle)
                        || str_contains(mb_strtolower($item['email']), $needle);
                });
            })
            ->sortByDesc('total')
            ->values();

        return view('Admin.customers.index', compact(
            'filteredCustomers',
            'totalPelanggan',
            'memberTerdaftar',
            'repeatPercentage'
        ));
    }

    public function show($id)
    {
        return redirect()->route('admin.customers.index');
    }
}