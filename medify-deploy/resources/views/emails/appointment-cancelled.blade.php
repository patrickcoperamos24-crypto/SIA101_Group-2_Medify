@extends('emails.layout')
@section('content')
    @if ($recipient === 'doctor')
        <p>Hello {{ $appointment->doctor->user->name }},</p>
        <p>
            An appointment was cancelled by
            {{ $cancelledBy === 'admin' ? 'the clinic administrator' : 'the patient' }}.
            The time slot is now free.
        </p>
    @else
        <p>Hi {{ $appointment->patient->user->name }},</p>
        <p>Your appointment was cancelled by the clinic administrator.</p>
    @endif

    @include('emails._details')
    @if ($appointment->reason) <p><strong>Reason:</strong> {{ $appointment->reason }}</p> @endif
@endsection