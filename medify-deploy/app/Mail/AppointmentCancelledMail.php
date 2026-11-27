<?php

namespace App\Mail;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AppointmentCancelledMail extends Mailable
{
    use Queueable, SerializesModels;

    // $recipient: 'patient' or 'doctor'. $cancelledBy: 'patient' or 'admin'
    public function __construct(
        public Appointment $appointment,
        public string $recipient,
        public string $cancelledBy,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Appointment cancelled');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.appointment-cancelled');
    }
}