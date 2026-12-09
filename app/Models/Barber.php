<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barber extends Model
{
    protected $fillable = [
        'name',
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function shifts()
    {
        return $this->hasMany(Shift::class);
    }
}
