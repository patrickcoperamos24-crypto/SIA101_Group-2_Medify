@extends('emails.layout')
@section('content')
    <p>Hi {{ $appointment->patient->user->name }},</p>
    <p>Good news! Your appointment has been <strong style="color:green">confirmed</strong>.</p>
    @include('emails._details')
    <p>Please arrive a few minutes early. If you cannot make it, cancel the appointment in Medify so another patient can use the slot.</p>
@endsection