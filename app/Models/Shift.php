<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Shift extends Model
{
    protected $fillable = [
        'barber_id',
        'shift_date',
        'shift_type',
    ];

    public function barber()
    {
        return $this->belongsTo(Barber::class);
    }

    /**
     * Cek apakah barber bertugas pada tanggal dan jam tertentu.
     */
    public static function cekKetersediaan(mixed $barberId, string $bookingDate, string $bookingTime): array
    {
        $shift = self::where('barber_id', $barberId)
            ->whereDate('shift_date', $bookingDate)
            ->first();

        $jam = Carbon::parse($bookingTime)->format('H:i');

        if (!$shift) {
            if ($jam < '10:00' || $jam >= '20:00') {
                return [
                    'valid'   => false,
                    'message' => 'Jam operasional barbershop adalah pukul 10:00 - 20:00 WITA.',
                ];
            }

            return ['valid' => true, 'message' => 'Tersedia'];
        }

        if ($shift->shift_type === 'off') {
            return [
                'valid'   => false,
                'message' => 'Barber sedang libur (Off) pada tanggal tersebut. Silakan pilih barber atau tanggal lain.',
            ];
        }

        $jamKerja = match ($shift->shift_type) {
            'pagi'  => ['start' => '10:00', 'end' => '18:00', 'label' => 'Shift Pagi (10:00 - 18:00 WITA)'],
            'siang' => ['start' => '13:00', 'end' => '20:00', 'label' => 'Shift Siang (13:00 - 20:00 WITA)'],
            default => ['start' => '10:00', 'end' => '20:00', 'label' => 'Full Day (10:00 - 20:00 WITA)'],
        };

        if ($jam < $jamKerja['start'] || $jam >= $jamKerja['end']) {
            return [
                'valid'   => false,
                'message' => "Barber hanya bertugas pada {$jamKerja['label']} di tanggal tersebut.",
            ];
        }

        return ['valid' => true, 'message' => 'Tersedia'];
    }
}