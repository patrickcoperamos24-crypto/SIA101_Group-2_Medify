<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesClinicData;
use Tests\TestCase;

class DeactivatedDoctorTest extends TestCase
{
    use CreatesClinicData, RefreshDatabase;

    public function test_deactivated_doctor_cannot_log_in(): void
    {
        $doctor = $this->makeDoctor();
        $doctor->user->update(['password' => 'password']);
        $doctor->update(['is_active' => false]);

        $this->post(route('login'), ['email' => $doctor->user->email, 'password' => 'password'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_doctor_with_an_open_session_is_logged_out_when_deactivated(): void
    {
        $doctor = $this->makeDoctor();

        $this->actingAs($doctor->user)
            ->get(route('doctor.dashboard'))
            ->assertOk();

        $doctor->update(['is_active' => false]);

        // fresh() mimics a real request, which reloads the user from the session
        $this->actingAs($doctor->user->fresh())
            ->get(route('doctor.dashboard'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_reactivated_doctor_can_log_in_again(): void
    {
        $doctor = $this->makeDoctor();
        $doctor->user->update(['password' => 'password']);
        $doctor->update(['is_active' => false]);
        $doctor->update(['is_active' => true]);

        $this->post(route('login'), ['email' => $doctor->user->email, 'password' => 'password'])
            ->assertRedirect(route('doctor.dashboard'));

        $this->assertAuthenticated();
    }
}