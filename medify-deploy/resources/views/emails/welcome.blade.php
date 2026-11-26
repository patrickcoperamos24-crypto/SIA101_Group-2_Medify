@extends('emails.layout')
@section('content')
    <p>Hi {{ $user->name }},</p>
    <p>Your Medify account is ready. You can now log in, choose a doctor, and book your appointments online.</p>
@endsection