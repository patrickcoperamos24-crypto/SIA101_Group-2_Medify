@extends('emails.layout')
@section('content')
    <p>Hi {{ $application->name }},</p>
    <p>Good news: your doctor application was approved.</p>
    <p>You can now log in at <a href="{{ url('/login') }}">{{ url('/login') }}</a> with this email address and the password you chose when you applied.</p>
    <p>After logging in, please add your weekly schedule under <strong>My schedule</strong> and upload a photo under <strong>My profile</strong>, so patients can book you.</p>
@endsection