<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Barber;

class BarberSeeder extends Seeder
{
    public function run(): void
    {
        Barber::insert([
            ['name' => 'Ryan'],
            ['name' => 'Eka'],
            ['name' => 'Dinar'],
        ]);
    }
}
