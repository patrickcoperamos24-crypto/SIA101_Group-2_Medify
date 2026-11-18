@extends('emails.layout')
@section('content')
    <p>Hi {{ $application->name }},</p>
    <p>We could not approve your doctor application.</p>
    <p><strong>Reason:</strong> {{ $application->rejection_reason }}</p>
    <p>For your privacy, the license image you uploaded has been deleted. If this was a mistake, you are welcome to apply again with the correct details.</p>
@endsection