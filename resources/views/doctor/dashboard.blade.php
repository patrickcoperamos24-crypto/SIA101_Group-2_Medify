@extends('layouts.doctor')
@section('title', 'Dashboard')
@section('content')
    <h1>Welcome, {{ auth()->user()->name }}</h1>
    <p>
        Today: {{ $counts['today'] }} |
        Pending requests: {{ $counts['pending'] }} |
        Upcoming approved: {{ $counts['upcoming'] }} |
        Completed: {{ $counts['completed'] }}
    </p>

    <h2>Today's appointments</h2>
    <table border="1" cellpadding="6">
        <tr><th>Time</th><th>Patient</th><th>Service</th><th>Status</th></tr>
        @forelse ($today as $a)
            <tr>
                <td>{{ \Carbon\Carbon::parse($a->appointment_time)->format('h:i A') }}</td>
                <td>{{ $a->patient->user->name }}</td>
                <td>{{ $a->service->service_name }}</td>
                <td>{{ ucfirst($a->status) }}</td>
            </tr>
        @empty
            <tr><td colspan="4">No appointments today.</td></tr>
        @endforelse
    </table>
@endsection