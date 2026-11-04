<?php

namespace Database\Seeders;

use App\Models\Patient;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            DoctorSeeder::class,
            ServiceSeeder::class,
        ]);

        $user = User::firstOrCreate(
            ['email' => 'patient@medify.test'],
            ['name' => 'Juan Dela Cruz', 'password' => 'password', 'role' => 'patient']
        );

        Patient::firstOrCreate(
            ['user_id' => $user->id],
            ['phone' => '09123456789', 'address' => 'Polangui, Albay']
        );
    }
}