<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        Service::insert([
            // Haircut
            ['name' => 'Basic Cut', 'category' => 'Haircut', 'price' => 35000],
            ['name' => 'Regular Cut', 'category' => 'Haircut', 'price' => 45000],
            ['name' => 'Deluxe Cut', 'category' => 'Haircut', 'price' => 55000],
            ['name' => 'Signature Cut', 'category' => 'Haircut', 'price' => 65000],
            ['name' => 'Premium Cut', 'category' => 'Haircut', 'price' => 80000],

            // Grooming
            ['name' => 'Beard Trim', 'category' => 'Grooming', 'price' => 25000],
            ['name' => 'Hot Towel Shaving', 'category' => 'Grooming', 'price' => 35000],
            ['name' => 'Hairwash & Styling', 'category' => 'Grooming', 'price' => 35000],
            ['name' => 'Hairwash + Cut', 'category' => 'Grooming', 'price' => 55000],
            ['name' => 'Face Treatment', 'category' => 'Grooming', 'price' => 45000],

            // Treatment
            ['name' => 'Hair Creambath', 'category' => 'Treatment', 'price' => 60000],
            ['name' => 'Hair Spa', 'category' => 'Treatment', 'price' => 75000],
            ['name' => 'Basic Colouring', 'category' => 'Treatment', 'price' => 100000],
            ['name' => 'Hair Colouring', 'category' => 'Treatment', 'price' => 150000],
            ['name' => 'Hair Perm', 'category' => 'Treatment', 'price' => null],

            // Package
            ['name' => 'Cut + Beard', 'category' => 'Package', 'price' => 60000],
            ['name' => 'Cut + Wash + Styling', 'category' => 'Package', 'price' => 70000],
            ['name' => 'Signature Package', 'category' => 'Package', 'price' => 85000],
        ]);
    }
}
