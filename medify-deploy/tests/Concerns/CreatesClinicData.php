<?php

namespace Tests\Concerns;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Schedule;
use App\Models\Service;
use App\Models\User;

trait CreatesClinicData
{
    protected function makeAdmin(): User
    {
        return User::create([
            'name' => 'Test Admin',
            'email' => 'admin@test.local',
            'password' => 'password',
            'role' => 'admin',
        ]);
    }

    protected function makePatient(string $email = 'patient@test.local'): Patient
    {
        $user = User::create([
            'name' => 'Test Patient',
            'email' => $email,
            'password' => 'password',
            'role' => 'patient',
        ]);

        return Patient::create(['user_id' => $user->id, 'phone' => '09123456789', 'address' => 'Test Address']);
    }

    // Available every day 09:00-12:00, so tests do not depend on the weekday
    protected function makeDoctor(string $email = 'doctor@test.local', string $name = 'Dr. Test Doctor'): Doctor
    {
        $user = User::create([
            'name' => $name,
            'email' => $email,
            'password' => 'password',
            'role' => 'doctor',
        ]);

        $doctor = Doctor::create(['user_id' => $user->id, 'specialization' => 'General Medicine', 'is_active' => true]);

        foreach (['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'] as $day) {
            Schedule::create([
                'doctor_id' => $doctor->id,
                'available_day' => $day,
                'start_time' => '09:00',
                'end_time' => '12:00',
            ]);
        }

        return $doctor;
    }

    protected function makeService(): Service
    {
        return Service::create(['service_name' => 'General Consultation', 'price' => 300, 'is_active' => true]);
    }

    protected function makeAppointment(
        Patient $patient,
        Doctor $doctor,
        Service $service,
        string $status = 'pending',
        string $time = '10:00',
        array $extra = [],
    ): Appointment {
        $date = today()->addDay()->toDateString();

        return Appointment::create(array_merge([
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'service_id' => $service->id,
            'appointment_date' => $date,
            'appointment_time' => $time,
            'status' => $status,
            'slot_lock' => in_array($status, ['pending', 'approved'], true)
                ? $doctor->id.'-'.$date.'-'.$time
                : null,
        ], $extra));
    }

    protected function bookingData(Doctor $doctor, Service $service, string $time = '10:00'): array
    {
        return [
            'doctor_id' => $doctor->id,
            'service_id' => $service->id,
            'appointment_date' => today()->addDay()->toDateString(),
            'appointment_time' => $time,
            'notes' => 'test booking',
        ];
    }
}