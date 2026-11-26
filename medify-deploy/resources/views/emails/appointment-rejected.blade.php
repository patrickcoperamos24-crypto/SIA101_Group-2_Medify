@extends('emails.layout')
@section('content')
    <p>Hi {{ $appointment->patient->user->name }},</p>
    <p>Unfortunately, your appointment request was <strong style="color:#b00020">declined</strong>.</p>
    @include('emails._details')
    @if ($appointment->reason) <p><strong>Reason:</strong> {{ $appointment->reason }}</p> @endif
    <p>You can book another time slot or choose a different doctor in Medify.</p>
@endsection