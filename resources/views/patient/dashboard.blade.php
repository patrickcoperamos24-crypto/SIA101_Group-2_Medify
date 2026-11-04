<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>Patient Dashboard</title></head>
<body>
    <h1>Welcome, {{ auth()->user()->name }}</h1>
    <p>Pending: {{ $counts['pending'] }} | Approved: {{ $counts['approved'] }} | Total: {{ $counts['total'] }}</p>

    <a href="{{ route('patient.doctors.index') }}">Doctors</a> |
    <a href="{{ route('patient.appointments.create') }}">Book appointment</a> |
    <a href="{{ route('patient.appointments.index') }}">My appointments</a>

    <form method="POST" action="{{ route('logout') }}">@csrf <button>Logout</button></form>

    <h2>Upcoming appointments</h2>
    @forelse ($upcoming as $a)
        <p>
            {{ $a->appointment_date->format('M d, Y') }}
            {{ \Carbon\Carbon::parse($a->appointment_time)->format('h:i A') }}
            with {{ $a->doctor->user->name }} ({{ $a->service->service_name }}) - {{ ucfirst($a->status) }}
        </p>
    @empty
        <p>No upcoming appointments.</p>
    @endforelse
</body>
</html>