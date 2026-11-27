<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Database\Seeder;

class DoctorSeeder extends Seeder
{
    public function run(): void
    {
        $doctors = [
            [
                'name' => 'Dr. Maria Santos',
                'email' => 'maria.santos@medify.test',
                'specialization' => 'General Medicine',
                'days' => ['Monday', 'Wednesday', 'Friday'],
                'start' => '09:00', 'end' => '12:00',
            ],
            [
                'name' => 'Dr. Jose Reyes',
                'email' => 'jose.reyes@medify.test',
                'specialization' => 'Pediatrics',
                'days' => ['Tuesday', 'Thursday'],
                'start' => '13:00', 'end' => '16:00',
            ],
            [
                'name' => 'Dr. Ana Cruz',
                'email' => 'ana.cruz@medify.test',
                'specialization' => 'Dentistry',
                'days' => ['Monday', 'Tuesday', 'Thursday'],
                'start' => '10:00', 'end' => '15:00',
            ],
            [
                'name' => 'Dr. Daniel Garcia',
                'email' => 'daniel.garcia@medify.test',
                'specialization' => 'Cardiology',
                'days' => ['Monday', 'Wednesday', 'Friday'],
                'start' => '09:00', 'end' => '14:00',
            ],
            [
                'name' => 'Dr. Sofia Mendoza',
                'email' => 'sofia.mendoza@medify.test',
                'specialization' => 'Dermatology',
                'days' => ['Tuesday', 'Thursday', 'Friday'],
                'start' => '10:00', 'end' => '16:00',
            ],
            [
                'name' => 'Dr. Rafael Torres',
                'email' => 'rafael.torres@medify.test',
                'specialization' => 'Obstetrics and Gynecology',
                'days' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
                'start' => '08:00', 'end' => '12:00',
            ],
        ];

        foreach ($doctors as $d) {
            $user = User::firstOrCreate(
                ['email' => $d['email']],
                [
                    'name' => $d['name'],
                    'password' => 'password',
                    'role' => 'doctor',
                ]
            );

            $doctor = Doctor::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'specialization' => $d['specialization'],
                    'is_active' => true,
                ]
            );

            foreach ($d['days'] as $day) {
                Schedule::firstOrCreate(
                    [
                        'doctor_id' => $doctor->id,
                        'available_day' => $day,
                    ],
                    [
                        'start_time' => $d['start'],
                        'end_time' => $d['end'],
                    ]
                );
            }
        }
    }
}