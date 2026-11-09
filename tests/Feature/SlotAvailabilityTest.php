<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesClinicData;
use Tests\TestCase;

class SlotAvailabilityTest extends TestCase
{
    use RefreshDatabase, CreatesClinicData;

    public function test_slots_are_generated_from_the_schedule(): void
    {
        $doctor = $this->makeDoctor();

        $slots = $doctor->availableSlots(today()->addDay()->toDateString());

        $this->assertSame(['09:00', '09:30', '10:00', '10:30', '11:00', '11:30'], $slots);
    }

    public function test_a_booked_slot_is_removed(): void
    {
        $doctor = $this->makeDoctor();
        $this->makeAppointment($this->makePatient(), $doctor, $this->makeService(), 'pending', '10:00');

        $slots = $doctor->availableSlots(today()->addDay()->toDateString());

        $this->assertNotContains('10:00', $slots);
        $this->assertContains('09:30', $slots);
    }

    public function test_cancelled_and_rejected_slots_are_free_again(): void
    {
        $doctor = $this->makeDoctor();
        $patient = $this->makePatient();
        $service = $this->makeService();

        $this->makeAppointment($patient, $doctor, $service, 'cancelled', '10:00');
        $this->makeAppointment($patient, $doctor, $service, 'rejected', '10:30');

        $slots = $doctor->availableSlots(today()->addDay()->toDateString());

        $this->assertContains('10:00', $slots);
        $this->assertContains('10:30', $slots);
    }

    public function test_a_day_without_schedule_has_no_slots(): void
    {
        $doctor = $this->makeDoctor();
        $doctor->schedules()->delete();

        $this->assertSame([], $doctor->availableSlots(today()->addDay()->toDateString()));
    }
}