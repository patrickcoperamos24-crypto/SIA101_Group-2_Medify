<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            'General Consultation' => 300,
            'Pediatric Check-up' => 400,
            'Dental Check-up' => 500,
            'Medical Certificate' => 150,
            'Laboratory Request' => 200,
        ];

        foreach ($services as $name => $price) {
            Service::firstOrCreate(
                ['service_name' => $name],
                ['price' => $price, 'is_active' => true]
            );
        }
    }
}