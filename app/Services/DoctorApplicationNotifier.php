<?php

namespace App\Services;

use App\Mail\DoctorApplicationReceivedMail;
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

    // Never let an email problem break the application
    private function send(string $to, Mailable $mailable, string $event, DoctorApplication $application): void
    {
        try {
            Mail::to($to)->send($mailable);
        } catch (\Throwable $e) {
            Log::error("Email [{$event}] to {$to} failed (application #{$application->id}): ".$e->getMessage());
        }
    }
}