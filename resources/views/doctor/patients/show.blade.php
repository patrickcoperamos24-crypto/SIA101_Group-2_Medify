@extends('layouts.doctor')
@section('title', $patient->user->name)
@section('content')
    <a href="{{ route('doctor.patients.index') }}">&larr; Back to my patients</a>

    <div class="mt-4 flex items-center gap-5">
        <x-patient-photo :patient="$patient" size="size-24" rounded="rounded-3xl" text="text-4xl" />
        <div>
            <h1 class="mb-0">{{ $patient->user->name }}</h1>
            <p class="mb-0 mt-1">
                {{ $patient->birth_date ? $patient->birth_date->age.' years old' : 'Age not provided' }}
                @if ($patient->sex)
                    &middot; {{ ucfirst($patient->sex) }}
                @endif
            </p>
        </div>
    </div>

    <div class="my-6 grid gap-4 sm:grid-cols-3">
        <x-stat-tile label="Completed visits" :value="$summary['completed']" tone="green" :delay="0" />
        <x-stat-tile label="Upcoming" :value="$summary['upcoming']" tone="blue" :delay="80" />
        <x-stat-tile label="All appointments with you" :value="$summary['total']" tone="rose" :delay="160" />
    </div>

    <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
        <div class="mb-4 text-lg font-extrabold text-slate-900">Contact information</div>
        <dl class="grid gap-4 text-sm sm:grid-cols-2">
            <div><dt class="text-slate-500">Email</dt><dd class="font-semibold text-slate-900">{{ $patient->user->email }}</dd></div>
            <div><dt class="text-slate-500">Phone</dt><dd class="font-semibold text-slate-900">{{ $patient->phone ?: 'Not provided' }}</dd></div>
            <div class="sm:col-span-2"><dt class="text-slate-500">Address</dt><dd class="font-semibold text-slate-900">{{ $patient->address ?: 'Not provided' }}</dd></div>
            <div><dt class="text-slate-500">Date of birth</dt><dd class="font-semibold text-slate-900">{{ $patient->birth_date?->format('M d, Y') ?? 'Not provided' }}</dd></div>
        </dl>
        <p class="mb-0 mt-4 text-xs text-slate-500">You can see this profile because the patient booked with you. Only your own appointments with them are listed below.</p>
    </div>

    <h2>Appointments with you</h2>
    <table>
        <tr><th>Date</th><th>Time</th><th>Service</th><th>Patient's notes</th><th>Status</th></tr>
        @foreach ($appointments as $a)
            <tr>
                <td>{{ $a->appointment_date->format('M d, Y') }}</td>
                <td>{{ \Carbon\Carbon::parse($a->appointment_time)->format('h:i A') }}</td>
                <td>{{ $a->service->service_name }}</td>
                <td>{{ $a->notes ?: '-' }}</td>
                <td>
                    <x-status-badge :status="$a->status" />
                    @if ($a->reason)
                        <div class="mt-1 text-xs text-slate-500">{{ $a->reason }}</div>
                    @endif
                </td>
            </tr>
        @endforeach
    </table>
@endsection