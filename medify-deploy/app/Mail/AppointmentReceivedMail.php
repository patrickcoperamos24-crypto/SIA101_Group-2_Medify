<?php

namespace App\Mail;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AppointmentReceivedMail extends Mailable
{
    use Queueable, SerializesModels;

    // $recipient is 'patient' or 'doctor'
    public function __construct(public Appointment $appointment, public string $recipient = 'patient') {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->recipient === 'doctor'
                ? 'New appointment request'
                : 'We received your appointment request'
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.appointment-received');
    }
}