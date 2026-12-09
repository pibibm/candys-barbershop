<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barber;
use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AdminReportController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->get('period', '30d');$today  = Carbon::today();

        [$startDate,$endDate, $periodLabel] = match ($period) {
            '7d'   => [$today->copy()->subDays(6),$today->copy(), '7 Hari Terakhir'],
            'year' => [$today->copy()->startOfYear(), $today->copy()->endOfYear(), 'Tahun Ini (' .$today->year . ')'],
            default => [$today->copy()->startOfMonth(), $today->copy()->endOfMonth(), 'Bulan Ini (' .$today->translatedFormat('M Y') . ')'],
        };

        $bookings = Booking::with(['service', 'barber', 'payment'])
            ->whereBetween('booking_date', [$startDate->toDateString(),$endDate->toDateString()])
            ->whereNotIn('status', ['cancelled', 'rejected'])
            ->get();

        $paidStatuses = ['paid', 'settlement', 'capture'];

        $getRevenue = function ($booking) use ($paidStatuses) {
            if ($booking->payment && in_array($booking->payment->status,$paidStatuses)) {
                return (float) $booking->payment->amount;
            }
            return (float) ($booking->service?->price ?? 0);
        };

        $dailyLabels   = [];
        $dailyRevenues = [];$dailyCounts   = [];

        if ($period === 'year') {
            for ($m = 1; $m <= 12; $m++) {$monthDate = Carbon::create($today->year,$m, 1);
                $dailyLabels[] =$monthDate->translatedFormat('M');

                $monthBookings =$bookings->filter(
                    fn ($b) => Carbon::parse($b->booking_date)->month ===$m
                );
                $dailyCounts[]   = $monthBookings->count();$dailyRevenues[] = $monthBookings->sum($getRevenue);
            }
        } else {
            for ($d = $startDate->copy();$d->lte($endDate);$d->addDay()) {
                $dateStr =$d->toDateString();
                $dailyLabels[] =$d->format('d M');

                $dayBookings =$bookings->where('booking_date', $dateStr);$dailyCounts[]   = $dayBookings->count();$dailyRevenues[] = $dayBookings->sum($getRevenue);
            }
        }

        $categoryGrouped =$bookings
            ->groupBy(fn ($b) => $b->service?->category ?? 'Lainnya')
            ->map(fn ($group) =>$group->count())
            ->sortDesc();

        $categoryLabels =$categoryGrouped->keys()->values()->toArray();
        $categoryCounts =$categoryGrouped->values()->toArray();

        $barbers = Barber::orderBy('name')->get();$monthlyTarget = $period === '7d' ? 2000000 : ($period === 'year' ? 60000000 : 6000000);

        $barberStats =$barbers->map(function ($barber) use ($bookings, $getRevenue,$monthlyTarget) {
            $barberBookings =$bookings->where('barber_id', $barber->id);$clientsCount   = $barberBookings->count();$revenue        = $barberBookings->sum($getRevenue);

            $topService =$barberBookings
                ->groupBy(fn ($b) => $b->service?->name ?? '-')
                ->map(fn ($g) =>$g->count())
                ->sortDesc()
                ->keys()
                ->first() ?? '-';

            $progress =$monthlyTarget > 0
                ? min(100, (int) round(($revenue / $monthlyTarget) * 100))
                : 0;

            return [
                'name'        => $barber->name,
                'clients'     => $clientsCount,
                'top_service' => $topService,
                'revenue'     => $revenue,
                'progress'    => $progress,
            ];
        })->sortByDesc('revenue')->values();

        if ($request->get('export') === 'csv') {
            $filename = 'laporan-barbershop-' .$period . '-' . now()->format('Ymd') . '.csv';

            return response()->streamDownload(function () use ($barberStats) {$handle = fopen('php://output', 'w');
                fputcsv($handle, ['Nama Barber', 'Total Pelanggan', 'Layanan Favorit', 'Kontribusi Omzet (Rp)', 'Target (%)']);

                foreach ($barberStats as$stat) {
                    fputcsv($handle, [$stat['name'],
                        $stat['clients'],$stat['top_service'],
                        $stat['revenue'],$stat['progress'] . '%',
                    ]);
                }

                fclose($handle);
            }, $filename, [
                'Content-Type' => 'text/csv',
            ]);
        }

        return view('Admin.reports.index', compact(
            'period',
            'periodLabel',
            'dailyLabels',
            'dailyRevenues',
            'dailyCounts',
            'categoryLabels',
            'categoryCounts',
            'barberStats'
        ));
    }
}