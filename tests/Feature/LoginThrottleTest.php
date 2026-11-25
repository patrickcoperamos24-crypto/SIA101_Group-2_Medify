<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesClinicData;
use Tests\TestCase;

class LoginThrottleTest extends TestCase
{
    use CreatesClinicData, RefreshDatabase;

    private function patientUser()
    {
        $patient = $this->makePatient();
        $patient->user->update(['password' => 'password']);

        return $patient->user;
    }

    private function wrongAttempts(string $email, int $times): void
    {
        for ($i = 0; $i < $times; $i++) {
            $this->post(route('login'), ['email' => $email, 'password' => 'wrong-password'])
                ->assertSessionHasErrors('email');
        }
    }

    public function test_login_is_blocked_after_five_failed_attempts(): void
    {
        $user = $this->patientUser();

        $this->wrongAttempts($user->email, 5);

        // Even the correct password is refused while locked out
        $this->post(route('login'), ['email' => $user->email, 'password' => 'password'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_successful_login_resets_the_counter(): void
    {
        $user = $this->patientUser();

        $this->wrongAttempts($user->email, 4);

        $this->post(route('login'), ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('patient.dashboard'));
        $this->assertAuthenticated();

        $this->post(route('logout'));

        // The counter restarted, so 4 more failures still do not lock the account
        $this->wrongAttempts($user->email, 4);

        $this->post(route('login'), ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('patient.dashboard'));
    }

    public function test_one_email_being_locked_does_not_block_another(): void
    {
        $locked = $this->patientUser();
        $other = $this->makePatient('other@test.local');
        $other->user->update(['password' => 'password']);

        $this->wrongAttempts($locked->email, 5);

        $this->post(route('login'), ['email' => $other->user->email, 'password' => 'password'])
            ->assertRedirect(route('patient.dashboard'));
    }
}