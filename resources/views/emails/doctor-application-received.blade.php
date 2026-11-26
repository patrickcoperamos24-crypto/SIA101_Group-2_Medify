@extends('emails.layout')
@section('content')
    <p>Hi {{ $application->name }},</p>
    <p>Thank you for applying to join Medify as a doctor. We received your application and license details.</p>
    <p>An administrator will review them. You will get another email once a decision is made. You can log in only after your application is approved.</p>
@endsections