<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesClinicData;
use Tests\TestCase;

class DoctorActionsTest extends TestCase
{
    use RefreshDatabase, CreatesClinicData;

    public function test_doctor_can_approve_a_pending_appointment(): void
    {
        $doctor = $this->makeDoctor();
        $appointment = $this->makeAppointment($this->makePatient(), $doctor, $this->makeService());

        $this->actingAs($doctor->user)
            ->patch(route('doctor.appointments.approve', $appointment))
            ->assertSessionHas('success');

        $this->assertSame('approved', $appointment->fresh()->status);
    }

    public function test_doctor_can_reject_with_a_reason_and_free_the_slot(): void
    {
        $doctor = $this->makeDoctor();
        $appointment = $this->makeAppointment($this->makePatient(), $doctor, $this->makeService());

        $this->actingAs($doctor->user)
            ->patch(route('doctor.appointments.reject', $appointment), ['reason' => 'Fully booked'])
            ->assertSessionHas('success');

        $appointment->refresh();
        $this->assertSame('rejected', $appointment->status);
        $this->assertSame('Fully booked', $appointment->reason);
        $this->assertNull($appointment->slot_lock);
    }

    public function test_rejection_requires_a_reason(): void
    {
        $doctor = $this->makeDoctor();
        $appointment = $this->makeAppointment($this->makePatient(), $doctor, $this->makeService());

        $this->actingAs($doctor->user)
            ->patch(route('doctor.appointments.reject', $appointment), [])
            ->assertSessionHasErrors('reason');

        $this->assertSame('pending', $appointment->fresh()->status);
    }

    public function test_doctor_can_complete_only_an_approved_appointment(): void
    {
        $doctor = $this->makeDoctor();
        $patient = $this->makePatient();
        $service = $this->makeService();

        $approved = $this->makeAppointment($patient, $doctor, $service, 'approved', '10:00');
        $pending = $this->makeAppointment($patient, $doctor, $service, 'pending', '10:30');

        $this->actingAs($doctor->user)->patch(route('doctor.appointments.complete', $approved));
        $this->actingAs($doctor->user)
            ->patch(route('doctor.appointments.complete', $pending))
            ->assertSessionHasErrors('appointment');

        $this->assertSame('completed', $approved->fresh()->status);
        $this->assertSame('pending', $pending->fresh()->status);
    }

    public function test_doctor_cannot_act_on_another_doctors_appointment(): void
    {
        $owner = $this->makeDoctor('owner@test.local', 'Dr. Owner');
        $other = $this->makeDoctor('other@test.local', 'Dr. Other');
        $appointment = $this->makeAppointment($this->makePatient(), $owner, $this->makeService());

        $this->actingAs($other->user)
            ->patch(route('doctor.appointments.approve', $appointment))
            ->assertForbidden();

        $this->assertSame('pending', $appointment->fresh()->status);
    }

    public function test_already_processed_appointments_cannot_be_approved_again(): void
    {
        $doctor = $this->makeDoctor();
        $appointment = $this->makeAppointment($this->makePatient(), $doctor, $this->makeService(), 'rejected');

        $this->actingAs($doctor->user)
            ->patch(route('doctor.appointments.approve', $appointment))
            ->assertSessionHasErrors('appointment');

        $this->assertSame('rejected', $appointment->fresh()->status);
    }

    public function test_doctor_can_add_a_schedule_but_not_an_overlapping_one(): void
    {
        $doctor = $this->makeDoctor();
        $doctor->schedules()->delete();

        $this->actingAs($doctor->user)
            ->post(route('doctor.schedule.store'), ['available_day' => 'Tuesday', 'start_time' => '09:00', 'end_time' => '11:00'])
            ->assertSessionHas('success');

        $this->actingAs($doctor->user)
            ->post(route('doctor.schedule.store'), ['available_day' => 'Tuesday', 'start_time' => '10:00', 'end_time' => '12:00'])
            ->assertSessionHasErrors('start_time');

        $this->assertSame(1, $doctor->schedules()->count());
    }
}