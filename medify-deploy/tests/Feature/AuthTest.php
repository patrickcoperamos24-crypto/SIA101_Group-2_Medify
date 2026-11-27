<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\Concerns\CreatesClinicData;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase, CreatesClinicData;

    public function test_admin_login_goes_to_admin_dashboard(): void
    {
        $admin = $this->makeAdmin();

        $this->post('/login', ['email' => $admin->email, 'password' => 'password'])
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_doctor_login_goes_to_doctor_dashboard(): void
    {
        $doctor = $this->makeDoctor();

        $this->post('/login', ['email' => $doctor->user->email, 'password' => 'password'])
            ->assertRedirect(route('doctor.dashboard'));
    }

    public function test_patient_login_goes_to_patient_dashboard(): void
    {
        $patient = $this->makePatient();

        $this->post('/login', ['email' => $patient->user->email, 'password' => 'password'])
            ->assertRedirect(route('patient.dashboard'));
    }

    public function test_wrong_password_is_rejected(): void
    {
        $patient = $this->makePatient();

        $this->post('/login', ['email' => $patient->user->email, 'password' => 'wrong-password'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_registration_creates_a_patient_profile_and_logs_in(): void
    {
        $this->post('/register', [
            'name' => 'New Patient',
            'email' => 'new.patient@test.local',
            'phone' => '09170000000',
            'address' => 'Naga City',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('patient.dashboard'));

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'new.patient@test.local', 'role' => 'patient']);
        $this->assertDatabaseHas('patients', ['phone' => '09170000000']);
    }

    public function test_passwords_are_stored_hashed(): void
    {
        $this->post('/register', [
            'name' => 'Hash Test',
            'email' => 'hash@test.local',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $user = User::where('email', 'hash@test.local')->first();

        $this->assertNotSame('password123', $user->password);
        $this->assertTrue(Hash::check('password123', $user->password));
    }

    public function test_duplicate_email_cannot_register(): void
    {
        $patient = $this->makePatient();

        $this->post('/register', [
            'name' => 'Copy',
            'email' => $patient->user->email,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertSessionHasErrors('email');
    }

    public function test_logout_ends_the_session(): void
    {
        $patient = $this->makePatient();

        $this->actingAs($patient->user)
            ->post('/logout')
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }
}