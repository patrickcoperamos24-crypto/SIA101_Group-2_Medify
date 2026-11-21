<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesClinicData;
use Tests\TestCase;

class HomeRedirectTest extends TestCase
{
    use RefreshDatabase, CreatesClinicData;

    public function test_guest_sees_the_landing_page(): void
    {
        $this->get('/')->assertOk();
    }

    public function test_patient_is_sent_to_the_patient_dashboard(): void
    {
        $patient = $this->makePatient();

        $this->actingAs($patient->user)->get('/')->assertRedirect(route('patient.dashboard'));
    }

    public function test_doctor_is_sent_to_the_doctor_dashboard(): void
    {
        $doctor = $this->makeDoctor();

        $this->actingAs($doctor->user)->get('/')->assertRedirect(route('doctor.dashboard'));
    }

    public function test_admin_is_sent_to_the_admin_dashboard(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin)->get('/')->assertRedirect(route('admin.dashboard'));
    }
}