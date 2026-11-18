<?php

namespace App\Services;

use App\Mail\DoctorApplicationApprovedMail;
use App\Mail\DoctorApplicationReceivedMail;
use App\Mail\DoctorApplicationRejectedMail;
use App\Models\DoctorApplication;
use Illuminate\Contracts\Mail\Mailable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class DoctorApplicationNotifier
{
    public function received(DoctorApplication $application): void
    {
        $this->send($application->email, new DoctorApplicationReceivedMail($application), 'doctor-application-received', $application);
    }

    public function approved(DoctorApplication $application): void
    {
        $this->send($application->email, new DoctorApplicationApprovedMail($application), 'doctor-application-approved', $application);
    }

    public function rejected(DoctorApplication $application): void
    {
        $this->send($application->email, new DoctorApplicationRejectedMail($application), 'doctor-application-rejected', $application);
    }

    // Never let an email problem break the review
    private function send(string $to, Mailable $mailable, string $event, DoctorApplication $application): void
    {
        try {
            Mail::to($to)->send($mailable);
        } catch (\Throwable $e) {
            Log::error("Email [{$event}] to {$to} failed (application #{$application->id}): ".$e->getMessage());
        }
    }
}