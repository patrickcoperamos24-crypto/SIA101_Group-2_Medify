@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')
    <h1>Dashboard</h1>
    <p>Overview of clinic activity.</p>

    @php
        $totals = [
            ['Patients', $stats['patients']],
            ['Active doctors', $stats['doctors']],
            ['Active services', $stats['services']],
        ];
    @endphp

    @if ($stats['applications'] > 0)
        <div class="mt-4 rounded-2xl border border-amber-200 bg-amber-50 px-5 py-3 text-sm text-amber-800">
            {{ $stats['applications'] }} doctor {{ \Illuminate\Support\Str::plural('application', $stats['applications']) }} waiting for review.
            <a href="{{ route('admin.applications.index') }}">Review applications</a>
        </div>
    @endif

    <div class="my-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-stat-tile label="Appointments today" :value="$stats['today']" tone="blue" :delay="0" />
        <x-stat-tile label="Pending requests" :value="$stats['pending']" tone="amber" :delay="80" />
        <x-stat-tile label="Approved" :value="$stats['approved']" tone="green" :delay="160" />
        <x-stat-tile label="Total appointments" :value="$stats['total']" tone="rose" :delay="240" />
    </div>

    <div class="grid divide-y divide-slate-200 rounded-2xl bg-white shadow-sm ring-1 ring-slate-200 sm:grid-cols-3 sm:divide-x sm:divide-y-0">
        @foreach ($totals as [$label, $value])
            <div class="flex items-baseline justify-between px-5 py-4">
                <span class="text-sm text-slate-500">{{ $label }}</span>
                <span class="text-xl font-bold text-slate-900">{{ $value }}</span>
            </div>
        @endforeach
    </div>

    <h2>Recent appointments</h2>
    <table>
        <tr><th>Date</th><th>Time</th><th>Patient</th><th>Doctor</th><th>Service</th><th>Status</th></tr>
        @forelse ($recent as $a)
            <tr>
                <td>{{ $a->appointment_date->format('M d, Y') }}</td>
                <td>{{ \Carbon\Carbon::parse($a->appointment_time)->format('h:i A') }}</td>
                <td>{{ $a->patient->user->name }}</td>
                <td>{{ $a->doctor->user->name }}</td>
                <td>{{ $a->service->service_name }}</td>
                <td><x-status-badge :status="$a->status" /></td>
            </tr>
        @empty
            <tr><td colspan="6">No appointments yet.</td></tr>
        @endforelse
    </table>

    <a href="{{ route('admin.appointments.index') }}">View all appointment records</a>
@endsection