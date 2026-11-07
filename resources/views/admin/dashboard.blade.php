@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')
    <h1>Admin Dashboard</h1>
    <p>
        Patients: {{ $stats['patients'] }} |
        Active doctors: {{ $stats['doctors'] }} |
        Active services: {{ $stats['services'] }}
    </p>
    <p>
        Appointments: {{ $stats['total'] }} total |
        {{ $stats['pending'] }} pending |
        {{ $stats['approved'] }} approved |
        {{ $stats['today'] }} today
    </p>

    <h2>Recent appointments</h2>
    <table border="1" cellpadding="6">
        <tr><th>Date</th><th>Time</th><th>Patient</th><th>Doctor</th><th>Service</th><th>Status</th></tr>
        @forelse ($recent as $a)
            <tr>
                <td>{{ $a->appointment_date->format('M d, Y') }}</td>
                <td>{{ \Carbon\Carbon::parse($a->appointment_time)->format('h:i A') }}</td>
                <td>{{ $a->patient->user->name }}</td>
                <td>{{ $a->doctor->user->name }}</td>
                <td>{{ $a->service->service_name }}</td>
                <td>{{ ucfirst($a->status) }}</td>
            </tr>
        @empty
            <tr><td colspan="6">No appointments yet.</td></tr>
        @endforelse
    </table>
@endsection