@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')
    <h1>Dashboard</h1>
    <p>Overview of clinic activity.</p>

    @php
        $cards = [
            ['Appointments today', $stats['today'], 'text-blue-700'],
            ['Pending requests', $stats['pending'], 'text-amber-600'],
            ['Approved', $stats['approved'], 'text-green-600'],
            ['Total appointments', $stats['total'], 'text-slate-900'],
        ];
        $totals = [
            ['Patients', $stats['patients']],
            ['Active doctors', $stats['doctors']],
            ['Active services', $stats['services']],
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

    <div class="grid divide-y divide-slate-200 rounded-xl bg-white shadow-sm ring-1 ring-slate-200 sm:grid-cols-3 sm:divide-x sm:divide-y-0">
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