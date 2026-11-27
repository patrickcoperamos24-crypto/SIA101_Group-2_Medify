<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesClinicData;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase, CreatesClinicData;

    public function test_guests_are_sent_to_login(): void
    {
        $this->get('/patient/dashboard')->assertRedirect(route('login'));
        $this->get('/doctor/dashboard')->assertRedirect(route('login'));
        $this->get('/admin/dashboard')->assertRedirect(route('login'));
    }

    public function test_patient_cannot_open_doctor_or_admin_pages(): void
    {
        $patient = $this->makePatient();

        $this->actingAs($patient->user)->get('/doctor/dashboard')->assertForbidden();
        $this->actingAs($patient->user)->get('/admin/dashboard')->assertForbidden();
    }

    public function test_doctor_cannot_open_patient_or_admin_pages(): void
    {
        $doctor = $this->makeDoctor();

        $this->actingAs($doctor->user)->get('/patient/dashboard')->assertForbidden();
        $this->actingAs($doctor->user)->get('/admin/dashboard')->assertForbidden();
    }

    public function test_admin_cannot_open_patient_or_doctor_pages(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin)->get('/patient/dashboard')->assertForbidden();
        $this->actingAs($admin)->get('/doctor/dashboard')->assertForbidden();
    }

    public function test_each_role_can_open_its_own_dashboard(): void
    {
        $patient = $this->makePatient();
        $doctor = $this->makeDoctor();
        $admin = $this->makeAdmin();

        $this->actingAs($patient->user)->get('/patient/dashboard')->assertOk();
        $this->actingAs($doctor->user)->get('/doctor/dashboard')->assertOk();
        $this->actingAs($admin)->get('/admin/dashboard')->assertOk();
    }
}