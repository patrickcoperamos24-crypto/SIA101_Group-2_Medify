<?php

namespace Tests\Feature;

use App\Models\Appointment;
use Database\Seeders\DemoDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DemoDataSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_every_status_is_seeded_with_consistent_slot_locks(): void
    {
        $this->seed(DemoDataSeeder::class);

        foreach (['pending', 'approved', 'rejected', 'cancelled', 'completed'] as $status) {
            $this->assertDatabaseHas('appointments', ['status' => $status]);
        }

        $this->assertSame(0, Appointment::whereIn('status', ['rejected', 'cancelled', 'completed'])->whereNotNull('slot_lock')->count());
        $this->assertSame(0, Appointment::whereIn('status', ['pending', 'approved'])->whereNull('slot_lock')->count());
    }

    public function test_open_demo_appointments_are_never_in_the_past(): void
    {
        $this->seed(DemoDataSeeder::class);

        $this->assertSame(0, Appointment::whereIn('status', ['pending', 'approved'])
            ->whereDate('appointment_date', '<', now()->toDateString())
            ->count());
    }

    public function test_running_the_demo_seeder_twice_does_not_duplicate_data(): void
    {
        $this->seed(DemoDataSeeder::class);
        $count = Appointment::count();

        $this->seed(DemoDataSeeder::class);

        $this->assertSame($count, Appointment::count());
    }
}