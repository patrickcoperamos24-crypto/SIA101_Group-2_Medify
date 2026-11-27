@extends('emails.layout')
@section('content')
    @if ($recipient === 'doctor')
        <p>Hello {{ $appointment->doctor->user->name }},</p>
        <p>You have a new appointment request waiting for your review:</p>
        @include('emails._details')
        @if ($appointment->notes) <p><strong>Patient notes:</strong> {{ $appointment->notes }}</p> @endif
        <p>Please log in to Medify and open <em>Appointments</em> to approve or reject it.</p>
    @else
        <p>Hi {{ $appointment->patient->user->name }},</p>
        <p>We received your appointment request. It is now <strong>pending</strong> until the doctor confirms it.</p>
        @include('emails._details')
        <p>You will get another email once the doctor responds.</p>
    @endif
@endsection