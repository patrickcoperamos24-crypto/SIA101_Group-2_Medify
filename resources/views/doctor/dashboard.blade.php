@extends('layouts.doctor')
@section('title', 'Dashboard')
@section('content')
    <div class="flex items-center gap-4">
        <x-doctor-photo :doctor="auth()->user()->doctor" size="size-16" />
        <div>
            <h1>Welcome, {{ auth()->user()->name }}</h1>
            <p class="mb-0 mt-1">Here is your day at a glance. <a href="{{ route('doctor.profile.edit') }}">Edit profile</a></p>
        </div>
    </div>

    <div class="my-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-stat-tile label="Today" :value="$counts['today']" tone="blue" :delay="0" />
        <x-stat-tile label="Pending requests" :value="$counts['pending']" tone="amber" :delay="80" />
        <x-stat-tile label="Upcoming approved" :value="$counts['upcoming']" tone="green" :delay="160" />
        <x-stat-tile label="Completed" :value="$counts['completed']" tone="rose" :delay="240" />
    </div>

    @if ($counts['pending'] > 0)
        <div class="rounded-2xl border border-amber-200 bg-amber-50 px-5 py-3 text-sm text-amber-800">
            You have {{ $counts['pending'] }} appointment {{ \Illuminate\Support\Str::plural('request', $counts['pending']) }} waiting for your decision.
            <a href="{{ route('doctor.appointments.index', ['status' => 'pending']) }}">Review requests</a>
        </div>
    @endif

    <h2>Today's appointments</h2>
    <table>
        <tr><th>Time</th><th>Patient</th><th>Service</th><th>Status</th></tr>
        @forelse ($today as $a)
            <tr>
                <td>{{ \Carbon\Carbon::parse($a->appointment_time)->format('h:i A') }}</td>
                <td>
                    <a href="{{ route('doctor.patients.show', $a->patient) }}" class="flex items-center gap-2 hover:no-underline">
                        <x-patient-photo :patient="$a->patient" size="size-8" />
                        <span class="font-semibold text-slate-900">{{ $a->patient->user->name }}</span>
                    </a>
                </td>
                <td>{{ $a->service->service_name }}</td>
                <td><x-status-badge :status="$a->status" /></td>
            </tr>
        @empty
            <tr><td colspan="4">No appointments today.</td></tr>
        @endforelse
    </table>
@endsection