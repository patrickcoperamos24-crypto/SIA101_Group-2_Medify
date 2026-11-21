@extends('layouts.doctor')
@section('title', 'Dashboard')
@section('content')
@php
    $doctor = auth()->user()->doctor;
    $hour = (int) now()->format('G');
    $greeting = $hour < 12 ? 'Good morning' : ($hour < 18 ? 'Good afternoon' : 'Good evening');
    $quick = [
        ['Manage my schedule', 'doctor.schedule.index', 'clock', 'bg-brand-50 text-brand-700'],
        ['All appointments', 'doctor.appointments.index', 'calendar', 'bg-green-50 text-green-700'],
        ['My patients', 'doctor.patients.index', 'users', 'bg-amber-50 text-amber-700'],
        ['Edit my profile', 'doctor.profile.edit', 'user', 'bg-rose-50 text-rose-600'],
    ];
@endphp

{{-- Welcome --}}
<section class="relative overflow-hidden rounded-[2rem] bg-linear-to-br from-brand-700 via-brand-800 to-brand-950 p-6 text-white shadow-lift sm:p-8">
    <span class="pointer-events-none absolute -right-10 -top-10 size-52 rounded-full bg-white/10"></span>
    <span class="pointer-events-none absolute -bottom-16 right-24 size-40 rounded-full bg-brand-400/20 blur-xl"></span>
    <div class="relative flex flex-wrap items-center gap-5">
        <x-doctor-photo :doctor="$doctor" size="size-20" rounded="rounded-3xl" bg="bg-white/20" />
        <div class="min-w-0 flex-1">
            <p class="text-sm font-semibold text-brand-200">{{ now()->format('l, F j') }}</p>
            <h1 class="mt-1 text-2xl font-extrabold tracking-tight sm:text-3xl">{{ $greeting }}, {{ auth()->user()->name }}</h1>
            <p class="mt-1.5 text-sm text-brand-100">
                @if ($counts['today'] > 0)
                    You have {{ $counts['today'] }} {{ \Illuminate\Support\Str::plural('appointment', $counts['today']) }} today.
                @else
                    No appointments today. Enjoy a lighter day.
                @endif
            </p>
        </div>
        <div class="grid grid-cols-3 gap-2 text-center sm:gap-3">
            @foreach ([['Today', $counts['today']], ['Pending', $counts['pending']], ['Upcoming', $counts['upcoming']]] as [$l, $v])
                <div class="rounded-2xl bg-white/12 px-4 py-2.5 ring-1 ring-white/15">
                    <div class="text-2xl font-extrabold leading-none">{{ $v }}</div>
                    <div class="mt-1 text-[11px] font-semibold uppercase tracking-wider text-brand-200">{{ $l }}</div>
                </div>
            @endforeach
        </div>
    </div>
</section>

@if ($counts['pending'] > 0)
    <div class="mt-5 flex flex-wrap items-center gap-3 rounded-3xl border border-amber-200 bg-amber-50 px-5 py-4 text-sm text-amber-800">
        <span class="flex size-10 items-center justify-center rounded-xl bg-white text-amber-700"><x-icon name="clock" class="size-5" /></span>
        <span class="min-w-0 flex-1 font-semibold">
            {{ $counts['pending'] }} appointment {{ \Illuminate\Support\Str::plural('request', $counts['pending']) }} waiting for your decision.
        </span>
        <a href="{{ route('doctor.appointments.index', ['status' => 'pending']) }}" class="btn btn-sm btn-primary">Review requests <x-icon name="arrow-right" class="size-4" /></a>
    </div>
@endif

<div class="mt-6 grid items-start gap-6 xl:grid-cols-[minmax(0,1fr)_21rem]">

    {{-- Today's timeline --}}
    <section class="card">
        <div class="mb-5 flex items-center justify-between gap-3">
            <div>
                <h2 class="text-lg font-extrabold text-slate-900">Today's schedule</h2>
                <p class="text-sm text-slate-500">{{ now()->format('l, F j') }}</p>
            </div>
            <a href="{{ route('doctor.appointments.index') }}" class="link-arrow">All appointments <x-icon name="arrow-right" class="size-4" /></a>
        </div>

        @forelse ($today as $a)
            <div class="group relative flex gap-4 pb-6 last:pb-0">
                @unless ($loop->last)
                    <span class="absolute left-[2.45rem] top-12 h-[calc(100%-2.5rem)] w-px bg-brand-100"></span>
                @endunless
                <div class="w-14 shrink-0 pt-3 text-right">
                    <div class="text-sm font-extrabold leading-none text-slate-900">{{ \Carbon\Carbon::parse($a->appointment_time)->format('h:i') }}</div>
                    <div class="mt-0.5 text-[11px] font-semibold uppercase text-slate-400">{{ \Carbon\Carbon::parse($a->appointment_time)->format('A') }}</div>
                </div>
                <span class="relative z-10 mt-3.5 size-3 shrink-0 rounded-full ring-4 ring-white {{ $a->status === 'approved' ? 'bg-emerald-500' : ($a->status === 'pending' ? 'bg-amber-500' : 'bg-brand-500') }}"></span>
                <a href="{{ route('doctor.patients.show', $a->patient) }}"
                    class="flex min-w-0 flex-1 items-center gap-3.5 rounded-2xl bg-slate-50 p-3.5 transition duration-200 hover:bg-brand-50 hover:shadow-card">
                    <x-patient-photo :patient="$a->patient" size="size-11" />
                    <div class="min-w-0 flex-1">
                        <p class="truncate font-bold text-slate-900">{{ $a->patient->user->name }}</p>
                        <p class="truncate text-sm text-slate-500">{{ $a->service->service_name }}</p>
                    </div>
                    <x-status-badge :status="$a->status" />
                </a>
            </div>
        @empty
            <x-empty-state icon="calendar" title="No appointments today" text="Your day is clear. New bookings will appear here." />
        @endforelse
    </section>

    {{-- Side --}}
    <aside class="space-y-6">
        <section class="card">
            <h2 class="mb-3 text-lg font-extrabold text-slate-900">Quick actions</h2>
            <div class="space-y-2">
                @foreach ($quick as [$label, $route, $icon, $tone])
                    <a href="{{ route($route) }}" class="group flex items-center gap-3 rounded-2xl p-2.5 transition duration-200 hover:bg-brand-50/70">
                        <span class="flex size-10 items-center justify-center rounded-xl {{ $tone }} transition group-hover:scale-110"><x-icon :name="$icon" /></span>
                        <span class="flex-1 text-sm font-bold text-slate-800">{{ $label }}</span>
                        <x-icon name="chevron-right" class="size-4 text-slate-300 transition group-hover:translate-x-1 group-hover:text-brand-600" />
                    </a>
                @endforeach
            </div>
        </section>

        <section class="card">
            <h2 class="mb-3 text-lg font-extrabold text-slate-900">Appointment summary</h2>
            <dl class="space-y-3 text-sm">
                <div class="flex items-center justify-between rounded-xl bg-brand-50 px-4 py-3"><dt class="font-semibold text-brand-800">Today</dt><dd class="text-lg font-extrabold text-brand-800">{{ $counts['today'] }}</dd></div>
                <div class="flex items-center justify-between rounded-xl bg-amber-50 px-4 py-3"><dt class="font-semibold text-amber-800">Pending requests</dt><dd class="text-lg font-extrabold text-amber-800">{{ $counts['pending'] }}</dd></div>
                <div class="flex items-center justify-between rounded-xl bg-green-50 px-4 py-3">
                    <dt class="font-semibold text-green-800">Upcoming approved</dt><dd class="text-lg font-extrabold text-green-800">{{ $counts['upcoming'] }}</dd>
                </div>
                <div class="flex items-center justify-between rounded-xl bg-slate-100 px-4 py-3"><dt class="font-semibold text-slate-700">Completed</dt><dd class="text-lg font-extrabold text-slate-700">{{ $counts['completed'] }}</dd></div>
            </dl>
            @if ($counts['upcoming'] > 0)
                <a href="{{ route('doctor.appointments.index', ['status' => 'approved']) }}" class="link-arrow mt-4">View upcoming <x-icon name="arrow-right" class="size-4" /></a>
            @endif
        </section>
    </aside>
</div>
@endsection
