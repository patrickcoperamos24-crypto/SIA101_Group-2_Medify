<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesClinicData;
use Tests\TestCase;

class DeactivationGuardTest extends TestCase
{
    use CreatesClinicData, RefreshDatabase;

    // makeDoctor() already has a 09:00-12:00 schedule for every weekday
    private function futureBooking($doctor, string $time = '10:00')
    {
        $date = now()->addDays(3);

        $this->makeAppointment($this->makePatient(), $doctor, $this->makeService(), 'pending', $time, [
            'appointment_date' => $date->toDateString(),
            'slot_lock' => $doctor->id.'-'.$date->toDateString().'-'.$time,
        ]);

        return $date;
    }

    private function updateDoctor($doctor, bool $active)
    {
        $payload = [
            'name' => $doctor->user->name,
            'email' => $doctor->user->email,
            'specialization' => $doctor->specialization,
        ];

        if ($active) {
            $payload['is_active'] = 1;
        }

        return $this->actingAs($this->makeAdmin())
            ->put(route('admin.doctors.update', $doctor), $payload);
    }

    public function test_doctor_with_open_future_appointments_cannot_be_deactivated(): void
    {
        $doctor = $this->makeDoctor();
        $this->futureBooking($doctor);

        $this->updateDoctor($doctor, false)->assertSessionHasErrors('is_active');

        $this->assertTrue($doctor->fresh()->is_active);
    }

    public function test_doctor_without_open_appointments_can_be_deactivated(): void
    {
        $doctor = $this->makeDoctor();

        $this->updateDoctor($doctor, false)->assertSessionHasNoErrors();

        $this->assertFalse($doctor->fresh()->is_active);
    }

    public function test_schedule_with_a_future_booking_cannot_be_deleted(): void
    {
        $doctor = $this->makeDoctor();
        $date = $this->futureBooking($doctor);

        // The schedule that covers the booked weekday
        $schedule = $doctor->schedules()->where('available_day', $date->format('l'))->first();

        $this->actingAs($doctor->user)
            ->delete(route('doctor.schedule.destroy', $schedule))
            ->assertSessionHasErrors('schedule');

        $this->assertDatabaseHas('schedules', ['id' => $schedule->id]);
    }

    public function test_schedule_on_a_day_without_bookings_can_be_deleted(): void
    {
        $doctor = $this->makeDoctor();
        $date = $this->futureBooking($doctor);

        // Any other weekday has no booking, so it can be removed
        $schedule = $doctor->schedules()->where('available_day', '!=', $date->format('l'))->first();

        $this->actingAs($doctor->user)
            ->delete(route('doctor.schedule.destroy', $schedule))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseMissing('schedules', ['id' => $schedule->id]);
    }
}