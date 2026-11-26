<?php

namespace Tests\Feature;

use App\Mail\AppointmentApprovedMail;
use App\Mail\AppointmentCancelledMail;
use App\Mail\AppointmentReceivedMail;
use App\Mail\AppointmentRejectedMail;
use App\Mail\WelcomeMail;
use App\Models\Appointment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\Concerns\CreatesClinicData;
use Tests\TestCase;

class EmailNotificationTest extends TestCase
{
    use RefreshDatabase, CreatesClinicData;

    public function test_welcome_email_is_sent_on_registration(): void
    {
        Mail::fake();

        $this->post('/register', [
            'name' => 'Mail Patient',
            'email' => 'mail.patient@test.local',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        Mail::assertSent(WelcomeMail::class, fn ($m) => $m->hasTo('mail.patient@test.local'));
    }

    public function test_booking_emails_the_patient_and_the_doctor(): void
    {
        Mail::fake();

        $patient = $this->makePatient();
        $doctor = $this->makeDoctor();

        $this->actingAs($patient->user)
            ->post(route('patient.appointments.store'), $this->bookingData($doctor, $this->makeService()));

        Mail::assertSent(AppointmentReceivedMail::class, 2);
        Mail::assertSent(AppointmentReceivedMail::class, fn ($m) => $m->hasTo($patient->user->email));
        Mail::assertSent(AppointmentReceivedMail::class, fn ($m) => $m->hasTo($doctor->user->email));
    }

    public function test_approval_emails_the_patient(): void
    {
        Mail::fake();

        $patient = $this->makePatient();
        $doctor = $this->makeDoctor();
        $appointment = $this->makeAppointment($patient, $doctor, $this->makeService());

        $this->actingAs($doctor->user)->patch(route('doctor.appointments.approve', $appointment));

        Mail::assertSent(AppointmentApprovedMail::class, fn ($m) => $m->hasTo($patient->user->email));
    }

    public function test_rejection_emails_the_patient(): void
    {
        Mail::fake();

        $patient = $this->makePatient();
        $doctor = $this->makeDoctor();
        $appointment = $this->makeAppointment($patient, $doctor, $this->makeService());

        $this->actingAs($doctor->user)
            ->patch(route('doctor.appointments.reject', $appointment), ['reason' => 'Fully booked']);

        Mail::assertSent(AppointmentRejectedMail::class, fn ($m) => $m->hasTo($patient->user->email));
    }

    public function test_patient_cancellation_emails_the_doctor_only(): void
    {
        Mail::fake();

        $patient = $this->makePatient();
        $doctor = $this->makeDoctor();
        $appointment = $this->makeAppointment($patient, $doctor, $this->makeService());

        $this->actingAs($patient->user)->patch(route('patient.appointments.cancel', $appointment));

        Mail::assertSent(AppointmentCancelledMail::class, 1);
        Mail::assertSent(AppointmentCancelledMail::class, fn ($m) => $m->hasTo($doctor->user->email));
    }

    public function test_admin_cancellation_emails_both(): void
    {
        Mail::fake();

        $patient = $this->makePatient();
        $doctor = $this->makeDoctor();
        $appointment = $this->makeAppointment($patient, $doctor, $this->makeService());

        $this->actingAs($this->makeAdmin())->patch(route('admin.appointments.cancel', $appointment));

        Mail::assertSent(AppointmentCancelledMail::class, 2);
    }

    public function test_booking_still_succeeds_when_the_mail_server_is_down(): void
    {
        Mail::shouldReceive('to')->andThrow(new \RuntimeException('SMTP server is down'));

        $patient = $this->makePatient();
        $doctor = $this->makeDoctor();

        $this->actingAs($patient->user)
            ->post(route('patient.appointments.store'), $this->bookingData($doctor, $this->makeService()))
            ->assertRedirect(route('patient.appointments.index'));

        $this->assertSame(1, Appointment::count());
    }
}