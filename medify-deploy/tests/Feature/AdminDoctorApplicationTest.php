<?php

namespace Tests\Feature;

use App\Mail\DoctorApplicationApprovedMail;
use App\Mail\DoctorApplicationRejectedMail;
use App\Models\DoctorApplication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\CreatesClinicData;
use Tests\TestCase;

class AdminDoctorApplicationTest extends TestCase
{
    use RefreshDatabase, CreatesClinicData;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
    }

    private function makeApplication(array $override = []): DoctorApplication
    {
        Storage::disk('local')->put('license-proofs/test.jpg', 'fake-image-bytes');

        return DoctorApplication::create(array_merge([
            'name' => 'Dr. Lara Mendoza',
            'email' => 'lara.mendoza@example.com',
            'specialization' => 'Cardiology',
            'license_number' => '0123456',
            'license_path' => 'license-proofs/test.jpg',
            'password' => 'password123',
        ], $override));
    }

    public function test_admin_sees_pending_applications(): void
    {
        $this->makeApplication();

        $this->actingAs($this->makeAdmin())
            ->get(route('admin.applications.index'))
            ->assertOk()
            ->assertSee('Dr. Lara Mendoza');
    }

    public function test_only_admins_can_open_applications_and_licenses(): void
    {
        $application = $this->makeApplication();
        $patient = $this->makePatient();
        $doctor = $this->makeDoctor();

        $urls = [
            route('admin.applications.index'),
            route('admin.applications.show', $application),
            route('admin.applications.license', $application),
        ];

        foreach ($urls as $url) {
            $this->actingAs($patient->user)->get($url)->assertForbidden();
            $this->actingAs($doctor->user)->get($url)->assertForbidden();
        }
    }

    public function test_guests_cannot_open_the_license_file(): void
    {
        $application = $this->makeApplication();

        $this->get(route('admin.applications.license', $application))->assertRedirect(route('login'));
    }

    public function test_admin_can_view_the_license_file(): void
    {
        $application = $this->makeApplication();

        $this->actingAs($this->makeAdmin())
            ->get(route('admin.applications.license', $application))
            ->assertOk();
    }

    public function test_approving_creates_a_doctor_who_can_log_in(): void
    {
        Mail::fake();
        $application = $this->makeApplication();

        $this->actingAs($this->makeAdmin())
            ->patch(route('admin.applications.approve', $application))
            ->assertRedirect(route('admin.applications.index'));

        $user = User::where('email', 'lara.mendoza@example.com')->firstOrFail();
        $this->assertSame('doctor', $user->role);
        $this->assertDatabaseHas('doctors', ['user_id' => $user->id, 'specialization' => 'Cardiology', 'is_active' => true]);
        $this->assertSame('approved', $application->fresh()->status);
        Mail::assertSent(DoctorApplicationApprovedMail::class, fn ($m) => $m->hasTo('lara.mendoza@example.com'));

        $this->post(route('logout'));
        $this->post('/login', ['email' => 'lara.mendoza@example.com', 'password' => 'password123']);
        $this->assertAuthenticatedAs($user);
    }

    public function test_an_application_cannot_be_approved_twice(): void
    {
        Mail::fake();
        $application = $this->makeApplication();
        $admin = $this->makeAdmin();

        $this->actingAs($admin)->patch(route('admin.applications.approve', $application));
        $this->actingAs($admin)->patch(route('admin.applications.approve', $application))
            ->assertSessionHasErrors('application');

        $this->assertSame(1, User::where('email', 'lara.mendoza@example.com')->count());
    }

    public function test_approval_is_blocked_when_the_email_is_already_taken(): void
    {
        Mail::fake();
        $application = $this->makeApplication();
        User::create(['name' => 'Someone', 'email' => 'lara.mendoza@example.com', 'password' => 'password', 'role' => 'patient']);

        $this->actingAs($this->makeAdmin())
            ->patch(route('admin.applications.approve', $application))
            ->assertSessionHasErrors('application');

        $this->assertSame('pending', $application->fresh()->status);
    }

    public function test_rejection_requires_a_reason(): void
    {
        $application = $this->makeApplication();

        $this->actingAs($this->makeAdmin())
            ->patch(route('admin.applications.reject', $application), ['reason' => ''])
            ->assertSessionHasErrors('reason');

        $this->assertSame('pending', $application->fresh()->status);
    }

    public function test_rejecting_deletes_the_license_and_emails_the_reason(): void
    {
        Mail::fake();
        $application = $this->makeApplication();

        $this->actingAs($this->makeAdmin())
            ->patch(route('admin.applications.reject', $application), ['reason' => 'License number does not match'])
            ->assertRedirect(route('admin.applications.index'));

        $fresh = $application->fresh();
        $this->assertSame('rejected', $fresh->status);
        $this->assertSame('License number does not match', $fresh->rejection_reason);
        Storage::disk('local')->assertMissing('license-proofs/test.jpg');
        $this->assertDatabaseMissing('users', ['email' => 'lara.mendoza@example.com']);
        Mail::assertSent(DoctorApplicationRejectedMail::class, fn ($m) => $m->hasTo('lara.mendoza@example.com'));
    }

    public function test_a_rejected_application_cannot_be_approved_and_its_license_is_gone(): void
    {
        Mail::fake();
        $application = $this->makeApplication();
        $admin = $this->makeAdmin();

        $this->actingAs($admin)->patch(route('admin.applications.reject', $application), ['reason' => 'Not valid']);

        $this->actingAs($admin)->patch(route('admin.applications.approve', $application))
            ->assertSessionHasErrors('application');
        $this->actingAs($admin)->get(route('admin.applications.license', $application))->assertNotFound();
        $this->assertDatabaseMissing('users', ['email' => 'lara.mendoza@example.com']);
    }

    public function test_dashboard_shows_the_number_of_pending_applications(): void
    {
        $this->makeApplication();

        $this->actingAs($this->makeAdmin())
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('waiting for review');
    }

    public function test_dashboard_has_no_alert_without_pending_applications(): void
    {
        $this->actingAs($this->makeAdmin())
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('No applications are waiting for review');
    }
}