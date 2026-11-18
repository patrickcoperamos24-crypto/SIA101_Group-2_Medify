<?php

namespace Tests\Feature;

use App\Mail\DoctorApplicationReceivedMail;
use App\Models\DoctorApplication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\CreatesClinicData;
use Tests\TestCase;

class DoctorApplicationTest extends TestCase
{
    use RefreshDatabase, CreatesClinicData;

    private function payload(array $override = []): array
    {
        return array_merge([
            'name' => 'Dr. Lara Mendoza',
            'email' => 'lara.mendoza@example.com',
            'specialization' => 'Cardiology',
            'license_number' => '0123456',
            'license' => UploadedFile::fake()->image('license.jpg', 600, 400),
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'consent' => '1',
        ], $override);
    }

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        Storage::fake('public');
    }

    public function test_application_form_is_open_to_guests(): void
    {
        $this->get(route('doctor-application.create'))->assertOk()->assertSee('Join as a doctor');
    }

    public function test_logged_in_users_are_sent_away_from_the_form(): void
    {
        $this->actingAs($this->makePatient()->user)
            ->get(route('doctor-application.create'))
            ->assertRedirect();
    }

    public function test_valid_application_is_saved_as_pending_without_creating_an_account(): void
    {
        Mail::fake();

        $this->post(route('doctor-application.store'), $this->payload())
            ->assertRedirect(route('doctor-application.received'));

        $application = DoctorApplication::firstOrFail();
        $this->assertSame('pending', $application->status);
        $this->assertSame('Cardiology', $application->specialization);
        $this->assertDatabaseMissing('users', ['email' => 'lara.mendoza@example.com']);
        Mail::assertSent(DoctorApplicationReceivedMail::class, fn ($m) => $m->hasTo('lara.mendoza@example.com'));
    }

    public function test_license_file_is_stored_privately(): void
    {
        Mail::fake();

        $this->post(route('doctor-application.store'), $this->payload());

        $path = DoctorApplication::firstOrFail()->license_path;
        Storage::disk('local')->assertExists($path);
        Storage::disk('public')->assertMissing($path);
    }

    public function test_wrong_file_type_is_rejected(): void
    {
        $this->post(route('doctor-application.store'), $this->payload([
            'license' => UploadedFile::fake()->create('license.exe', 100, 'application/octet-stream'),
        ]))->assertSessionHasErrors('license');

        $this->assertDatabaseCount('doctor_applications', 0);
    }

    public function test_consent_is_required(): void
    {
        $this->post(route('doctor-application.store'), $this->payload(['consent' => null]))
            ->assertSessionHasErrors('consent');
    }

    public function test_email_of_an_existing_account_is_rejected(): void
    {
        $existing = $this->makePatient()->user;

        $this->post(route('doctor-application.store'), $this->payload(['email' => $existing->email]))
            ->assertSessionHasErrors('email');
    }

    public function test_second_pending_application_with_same_email_is_rejected(): void
    {
        Mail::fake();

        $this->post(route('doctor-application.store'), $this->payload());
        $this->post(route('doctor-application.store'), $this->payload())
            ->assertSessionHasErrors('email');

        $this->assertDatabaseCount('doctor_applications', 1);
    }

    public function test_password_is_stored_hashed(): void
    {
        Mail::fake();

        $this->post(route('doctor-application.store'), $this->payload());

        $application = DoctorApplication::firstOrFail();
        $this->assertNotSame('password123', $application->getRawOriginal('password'));
        $this->assertTrue(Hash::check('password123', $application->getRawOriginal('password')));
    }

    public function test_pending_applicant_cannot_log_in(): void
    {
        Mail::fake();

        $this->post(route('doctor-application.store'), $this->payload());
        $this->post('/login', ['email' => 'lara.mendoza@example.com', 'password' => 'password123'])
            ->assertSessionHasErrors();

        $this->assertGuest();
    }

    public function test_application_is_saved_even_when_the_mail_server_is_down(): void
    {
        Mail::shouldReceive('to')->andThrow(new \RuntimeException('smtp down'));

        $this->post(route('doctor-application.store'), $this->payload())
            ->assertRedirect(route('doctor-application.received'));

        $this->assertDatabaseCount('doctor_applications', 1);
    }
}