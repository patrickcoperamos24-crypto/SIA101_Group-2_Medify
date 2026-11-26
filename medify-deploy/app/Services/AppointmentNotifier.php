<?php

namespace App\Services;

use App\Mail\AppointmentApprovedMail;
use App\Mail\AppointmentCancelledMail;
use App\Mail\AppointmentReceivedMail;
use App\Mail\AppointmentRejectedMail;
use App\Mail\WelcomeMail;
use App\Models\Appointment;
use App\Models\User;
use Illuminate\Contracts\Mail\Mailable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class AppointmentNotifier
{
    public function welcome(User $user): void
    {
        $this->send($user->email, new WelcomeMail($user), 'welcome');
    }

    public function received(Appointment $appointment): void
    {
        $this->load($appointment);

        $this->send($appointment->patient->user->email, new AppointmentReceivedMail($appointment, 'patient'), 'received', $appointment);
        $this->send($appointment->doctor->user->email, new AppointmentReceivedMail($appointment, 'doctor'), 'received-doctor', $appointment);
    }

    public function approved(Appointment $appointment): void
    {
        $this->load($appointment);

        $this->send($appointment->patient->user->email, new AppointmentApprovedMail($appointment), 'approved', $appointment);
    }

    public function rejected(Appointment $appointment): void
    {
        $this->load($appointment);

        $this->send($appointment->patient->user->email, new AppointmentRejectedMail($appointment), 'rejected', $appointment);
    }

    // $cancelledBy: 'patient' (tell the doctor) or 'admin' (tell both)
    public function cancelled(Appointment $appointment, string $cancelledBy): void
    {
        $this->load($appointment);

        if ($cancelledBy === 'admin') {
            $this->send($appointment->patient->user->email, new AppointmentCancelledMail($appointment, 'patient', 'admin'), 'cancelled', $appointment);
        }

        $this->send($appointment->doctor->user->email, new AppointmentCancelledMail($appointment, 'doctor', $cancelledBy), 'cancelled-doctor', $appointment);
    }

    private function load(Appointment $appointment): void
    {
        $appointment->loadMissing(['patient.user', 'doctor.user', 'service']);
    }

    // Never let an email problem break the booking
    private function send(string $to, Mailable $mailable, string $event, ?Appointment $appointment = null): void
    {
        try {
            Mail::to($to)->send($mailable);
        } catch (\Throwable $e) {
            Log::error("Email [{$event}] to {$to} failed"
                .($appointment ? " (appointment #{$appointment->id})" : '')
                .': '.$e->getMessage());
        }
    }
}