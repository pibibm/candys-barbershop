<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barber;
use App\Models\Shift;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AdminShiftController extends Controller
{
    public function index(Request $request)
    {
        $baseDate = $request->filled('week')
            ? Carbon::parse($request->week)
            : Carbon::today();

        $startOfWeek = $baseDate->copy()->startOfWeek(Carbon::MONDAY);
        $endOfWeek   = $startOfWeek->copy()->endOfWeek(Carbon::SUNDAY);

        $weekDates = [];
        for ($date = $startOfWeek->copy(); $date->lte($endOfWeek); $date->addDay()) {
            $weekDates[] = $date->copy();
        }

        $barbers = Barber::orderBy('name')->get();

        $shifts = Shift::whereBetween('shift_date', [
                $startOfWeek->toDateString(),
                $endOfWeek->toDateString(),
            ])
            ->get()
            ->groupBy(function ($item) {
                return $item->barber_id . '_' . $item->shift_date;
            });

        $prevWeek = $startOfWeek->copy()->subWeek()->toDateString();
        $nextWeek = $startOfWeek->copy()->addWeek()->toDateString();

        return view('Admin.shifts.index', compact(
            'barbers',
            'weekDates',
            'shifts',
            'startOfWeek',
            'endOfWeek',
            'prevWeek',
            'nextWeek'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'barber_id'  => 'required|exists:barbers,id',
            'shift_date' => 'required|date',
            'shift_type' => 'required|in:pagi,siang,full,off',
        ]);

        Shift::updateOrCreate(
            [
                'barber_id'  => $validated['barber_id'],
                'shift_date' => $validated['shift_date'],
            ],
            [
                'shift_type' => $validated['shift_type'],
            ]
        );

        return back()->with('success', 'Jadwal shift berhasil disimpan.');
    }

    public function update(Request $request, int|string $id)
    {
        $shift = Shift::findOrFail($id);

        $validated = $request->validate([
            'shift_type' => 'required|in:pagi,siang,full,off',
        ]);

        $shift->update($validated);

        return back()->with('success', 'Jadwal shift berhasil diperbarui.');
    }

    public function destroy(int|string $id)
    {
        Shift::findOrFail($id)->delete();

        return back()->with('success', 'Jadwal shift berhasil dihapus.');
    }
}