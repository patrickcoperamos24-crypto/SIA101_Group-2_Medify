@extends('layouts.doctor')
@section('title', 'Dashboard')
@section('content')
    <h1>Welcome, {{ auth()->user()->name }}</h1>
    <p>Here is your day at a glance.</p>

    @php
        $cards = [
            ['Today', $counts['today'], 'text-blue-700'],
            ['Pending requests', $counts['pending'], 'text-amber-600'],
            ['Upcoming approved', $counts['upcoming'], 'text-green-600'],
            ['Completed', $counts['completed'], 'text-slate-900'],
        ];
    @endphp

    <div class="my-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($cards as [$label, $value, $color])
            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
                <div class="text-sm font-medium text-slate-500">{{ $label }}</div>
                <div class="mt-2 text-3xl font-bold {{ $color }}">{{ $value }}</div>
            </div>
        @endforeach
    </div>

    @if ($counts['pending'] > 0)
        <div class="rounded-xl border border-amber-200 bg-amber-50 px-5 py-3 text-sm text-amber-800">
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
                <td>{{ $a->patient->user->name }}</td>
                <td>{{ $a->service->service_name }}</td>
                <td><x-status-badge :status="$a->status" /></td>
            </tr>
        @empty
            <tr><td colspan="4">No appointments today.</td></tr>
        @endforelse
    </table>
@endsection