<?php

namespace Tests\Feature;

use App\Models\Appointment;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesClinicData;
use Tests\TestCase;

class BookingTest extends TestCase
{
    use RefreshDatabase, CreatesClinicData;

    public function test_patient_can_book_an_available_slot(): void
    {
        $patient = $this->makePatient();
        $doctor = $this->makeDoctor();
        $service = $this->makeService();

        $this->actingAs($patient->user)
            ->post(route('patient.appointments.store'), $this->bookingData($doctor, $service))
            ->assertRedirect(route('patient.appointments.index'));

        $this->assertDatabaseHas('appointments', [
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'status' => 'pending',
            'appointment_time' => '10:00',
        ]);
    }

    public function test_two_patients_cannot_book_the_same_slot(): void
    {
        $first = $this->makePatient('first@test.local');
        $second = $this->makePatient('second@test.local');
        $doctor = $this->makeDoctor();
        $service = $this->makeService();
        $data = $this->bookingData($doctor, $service);

        $this->actingAs($first->user)->post(route('patient.appointments.store'), $data);

        $this->actingAs($second->user)
            ->post(route('patient.appointments.store'), $data)
            ->assertSessionHasErrors('appointment_time');

        $this->assertSame(1, Appointment::count());
    }

    public function test_database_blocks_duplicate_slot_locks(): void
    {
        $doctor = $this->makeDoctor();
        $service = $this->makeService();

        $this->makeAppointment($this->makePatient('a@test.local'), $doctor, $service, 'pending', '10:00');

        $this->expectException(UniqueConstraintViolationException::class);

        $this->makeAppointment($this->makePatient('b@test.local'), $doctor, $service, 'pending', '10:00');
    }

    public function test_past_dates_are_rejected(): void
    {
        $patient = $this->makePatient();
        $doctor = $this->makeDoctor();
        $service = $this->makeService();

        $data = array_merge($this->bookingData($doctor, $service), [
            'appointment_date' => today()->subDay()->toDateString(),
        ]);

        $this->actingAs($patient->user)
            ->post(route('patient.appointments.store'), $data)
            ->assertSessionHasErrors('appointment_date');
    }

    public function test_time_outside_the_schedule_is_rejected(): void
    {
        $patient = $this->makePatient();
        $doctor = $this->makeDoctor();
        $service = $this->makeService();

        $this->actingAs($patient->user)
            ->post(route('patient.appointments.store'), $this->bookingData($doctor, $service, '15:00'))
            ->assertSessionHasErrors('appointment_time');
    }

    public function test_inactive_doctor_cannot_be_booked(): void
    {
        $patient = $this->makePatient();
        $doctor = $this->makeDoctor();
        $service = $this->makeService();
        $doctor->update(['is_active' => false]);

        $this->actingAs($patient->user)
            ->post(route('patient.appointments.store'), $this->bookingData($doctor, $service))
            ->assertNotFound();
    }

    public function test_patient_can_cancel_and_the_slot_is_freed(): void
    {
        $patient = $this->makePatient();
        $doctor = $this->makeDoctor();
        $appointment = $this->makeAppointment($patient, $doctor, $this->makeService());

        $this->actingAs($patient->user)
            ->patch(route('patient.appointments.cancel', $appointment))
            ->assertSessionHas('success');

        $appointment->refresh();
        $this->assertSame('cancelled', $appointment->status);
        $this->assertNull($appointment->slot_lock);
    }

    public function test_patient_cannot_cancel_someone_elses_appointment(): void
    {
        $owner = $this->makePatient('owner@test.local');
        $other = $this->makePatient('other@test.local');
        $appointment = $this->makeAppointment($owner, $this->makeDoctor(), $this->makeService());

        $this->actingAs($other->user)
            ->patch(route('patient.appointments.cancel', $appointment))
            ->assertForbidden();

        $this->assertSame('pending', $appointment->fresh()->status);
    }
}