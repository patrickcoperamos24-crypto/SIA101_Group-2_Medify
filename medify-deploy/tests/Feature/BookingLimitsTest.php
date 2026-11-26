<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesClinicData;
use Tests\TestCase;

class BookingLimitsTest extends TestCase
{
    use CreatesClinicData, RefreshDatabase;

    private function book($patient, $doctor, $service, string $date, string $time = '10:00')
    {
        return $this->actingAs($patient->user)->post(route('patient.appointments.store'), [
            'doctor_id' => $doctor->id,
            'service_id' => $service->id,
            'appointment_date' => $date,
            'appointment_time' => $time,
        ]);
    }

    public function test_booking_more_than_60_days_ahead_is_rejected(): void
    {
        $patient = $this->makePatient();
        $doctor = $this->makeDoctor();
        $service = $this->makeService();

        $this->book($patient, $doctor, $service, now()->addDays(61)->toDateString())
            ->assertSessionHasErrors('appointment_date');
    }

    public function test_patient_cannot_hold_more_than_three_active_appointments(): void
    {
        $patient = $this->makePatient();
        $doctor = $this->makeDoctor();
        $service = $this->makeService();

        foreach ([5, 6, 7] as $days) {
            $date = now()->addDays($days)->toDateString();

            $this->makeAppointment($patient, $doctor, $service, 'pending', '09:00', [
                'appointment_date' => $date,
                'slot_lock' => $doctor->id.'-'.$date.'-09:00',
            ]);
        }

        $this->book($patient, $doctor, $service, now()->addDays(10)->toDateString())
            ->assertSessionHasErrors([
                'appointment_time' => 'You already have 3 active appointments. Cancel one or wait until it is completed before booking another.',
            ]);
    }

    public function test_patient_cannot_book_two_appointments_at_the_same_date_and_time(): void
    {
        $patient = $this->makePatient();
        $doctorA = $this->makeDoctor();
        $doctorB = $this->makeDoctor('doctor2@test.local', 'Dr. Second Doctor');
        $service = $this->makeService();
        $date = now()->addDays(5)->toDateString();

        $this->makeAppointment($patient, $doctorA, $service, 'pending', '10:00', [
            'appointment_date' => $date,
            'slot_lock' => $doctorA->id.'-'.$date.'-10:00',
        ]);

        $this->book($patient, $doctorB, $service, $date, '10:00')
            ->assertSessionHasErrors([
                'appointment_time' => 'You already have an appointment at that date and time.',
            ]);
    }
}