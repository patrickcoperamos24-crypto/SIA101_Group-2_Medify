@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')
@php
    $first = explode(' ', auth()->user()->name)[0];
    $total = max(1, (int) $stats['total']);
    $other = max(0, $stats['total'] - $stats['approved'] - $stats['pending']);
    $segments = [
        ['Approved', $stats['approved'], 'bg-emerald-500', 'text-green-700'],
        ['Pending', $stats['pending'], 'bg-amber-400', 'text-amber-700'],
        ['Completed, cancelled or rejected', $other, 'bg-brand-300', 'text-brand-700'],
    ];
    $quick = [
        ['Review applications', 'admin.applications.index', 'document', 'bg-amber-50 text-amber-700'],
        ['Manage appointments', 'admin.appointments.index', 'calendar', 'bg-brand-50 text-brand-700'],
        ['Add a doctor', 'admin.doctors.create', 'heart', 'bg-green-50 text-green-700'],
        ['Add a service', 'admin.services.create', 'sparkles', 'bg-rose-50 text-rose-600'],
    ];
    $glance = [
        ['Patients', $stats['patients'], 'users', 'admin.patients.index'],
        ['Active doctors', $stats['doctors'], 'heart', 'admin.doctors.index'],
        ['Active services', $stats['services'], 'sparkles', 'admin.services.index'],
    ];
    $tones = ['pending' => 'amber', 'approved' => 'green', 'rejected' => 'rose', 'cancelled' => 'slate', 'completed' => 'brand'];
@endphp

<x-page-header :title="'Welcome back, '.$first.'!'" subtitle="Here's what's happening at your clinic today.">
    <a href="{{ route('admin.appointments.index') }}" class="btn btn-outline">All appointments</a>
    <a href="{{ route('admin.doctors.create') }}" class="btn btn-primary"><x-icon name="plus-circle" class="size-5" /> Add doctor</a>
</x-page-header>

@if ($stats['applications'] > 0)
    <div class="mb-6 flex flex-wrap items-center gap-3 rounded-3xl border border-amber-200 bg-amber-50 px-5 py-4 text-sm text-amber-800">
        <span class="flex size-10 items-center justify-center rounded-xl bg-white text-amber-700"><x-icon name="document" class="size-5" /></span>
        <span class="min-w-0 flex-1 font-semibold">
            {{ $stats['applications'] }} doctor {{ \Illuminate\Support\Str::plural('application', $stats['applications']) }} waiting for review.
        </span>
        <a href="{{ route('admin.applications.index') }}" class="btn btn-sm btn-primary">Review now <x-icon name="arrow-right" class="size-4" /></a>
    </div>
@endif

{{-- Key statistics --}}
<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <x-stat-tile label="Appointments today" :value="$stats['today']" tone="blue" icon="calendar" :delay="0" />
    <x-stat-tile label="Pending requests" :value="$stats['pending']" tone="amber" icon="clock" :delay="80" />
    <x-stat-tile label="Approved" :value="$stats['approved']" tone="green" icon="check-circle" :delay="160" />
    <x-stat-tile label="Total appointments" :value="$stats['total']" tone="rose" icon="document" :delay="240" />
</div>

<div class="mt-6 grid items-start gap-6 xl:grid-cols-[minmax(0,1fr)_21rem]">

    <div class="min-w-0 space-y-6">

        {{-- Appointment overview (derived from the stats above) --}}
        <section class="card">
            <div class="mb-5 flex flex-wrap items-end justify-between gap-2">
                <div>
                    <h2 class="!m-0 text-lg font-extrabold text-slate-900">Appointment overview</h2>
                    <p class="text-sm text-slate-500">How all {{ $stats['total'] }} appointments are distributed.</p>
                </div>
            </div>
            @if ($stats['total'] > 0)
                <div class="flex h-4 overflow-hidden rounded-full bg-slate-100" role="img" aria-label="Appointment status distribution">
                    @foreach ($segments as [$label, $value, $bg])
                        @if ($value > 0)
                            <span class="{{ $bg }} transition-all duration-700" style="width: {{ ($value / $total) * 100 }}%" title="{{ $label }}: {{ $value }}"></span>
                        @endif
                    @endforeach
                </div>
                <dl class="mt-5 grid gap-3 sm:grid-cols-3">
                    @foreach ($segments as [$label, $value, $bg, $fg])
                        <div class="rounded-2xl bg-slate-50 p-4">
                            <dt class="flex items-center gap-2 text-xs font-semibold text-slate-500"><span class="size-2.5 rounded-full {{ $bg }}"></span>{{ $label }}</dt>
                            <dd class="mt-1.5 flex items-baseline gap-2"><span class="text-2xl font-extrabold {{ $fg }}">{{ $value }}</span><span class="text-xs font-semibold text-slate-400">{{ round(($value / $total) * 100) }}%</span></dd>
                        </div>
                    @endforeach
                </dl>
            @else
                <x-empty-state icon="calendar" title="No appointments yet" text="The overview appears once patients start booking." class="!py-8" />
            @endif
        </section>

        {{-- Recent appointments --}}
        <section class="card">
            <div class="mb-4 flex items-center justify-between gap-3">
                <div>
                    <h2 class="!m-0 text-lg font-extrabold text-slate-900">Recent appointments</h2>
                    <p class="text-sm text-slate-500">The latest bookings across the clinic.</p>
                </div>
                <a href="{{ route('admin.appointments.index') }}" class="link-arrow">View all <x-icon name="arrow-right" class="size-4" /></a>
            </div>

            @forelse ($recent as $a)
                <div class="flex flex-wrap items-center gap-x-4 gap-y-2 rounded-2xl p-3 transition duration-200 hover:bg-brand-50/50">
                    <x-date-tile :date="$a->appointment_date" :tone="$tones[$a->status] ?? 'brand'" class="!size-12" />
                    <div class="min-w-0 flex-1 basis-48">
                        <p class="truncate font-bold text-slate-900">{{ $a->patient->user->name }}</p>
                        <p class="truncate text-sm text-slate-500">with {{ $a->doctor->user->name }} &middot; {{ $a->service->service_name }}</p>
                    </div>
                    <span class="text-sm font-semibold text-slate-600">{{ \Carbon\Carbon::parse($a->appointment_time)->format('h:i A') }}</span>
                    <x-status-badge :status="$a->status" />
                </div>
                @if (! $loop->last)<div class="mx-3 border-t border-slate-100"></div>@endif
            @empty
                <x-empty-state icon="calendar" title="No appointments yet" class="!py-8" />
            @endforelse
        </section>
    </div>

    {{-- Side --}}
    <aside class="space-y-6">
        <section class="card">
            <h2 class="!mb-3 !mt-0 text-lg font-extrabold text-slate-900">Quick actions</h2>
            <div class="space-y-1.5">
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
            <h2 class="!mb-3 !mt-0 text-lg font-extrabold text-slate-900">Clinic at a glance</h2>
            <div class="space-y-2">
                @foreach ($glance as [$label, $value, $icon, $route])
                    <a href="{{ route($route) }}" class="group flex items-center gap-3 rounded-2xl bg-slate-50 p-3.5 transition duration-200 hover:bg-brand-50">
                        <span class="flex size-10 items-center justify-center rounded-xl bg-white text-brand-700 shadow-xs"><x-icon :name="$icon" /></span>
                        <span class="flex-1 text-sm font-semibold text-slate-600">{{ $label }}</span>
                        <span class="text-xl font-extrabold text-slate-900">{{ $value }}</span>
                    </a>
                @endforeach
            </div>
        </section>

        <section class="card @if ($stats['applications'] > 0) !bg-amber-50 !ring-amber-200 @endif">
            <h2 class="!mb-1 !mt-0 text-lg font-extrabold text-slate-900">Doctor applications</h2>
            @if ($stats['applications'] > 0)
                <p class="!m-0 text-sm text-amber-800">{{ $stats['applications'] }} pending {{ \Illuminate\Support\Str::plural('application', $stats['applications']) }} to review.</p>
                <a href="{{ route('admin.applications.index') }}" class="btn btn-sm btn-primary mt-4">Review applications</a>
            @else
                <p class="!m-0 text-sm text-slate-500">No applications are waiting for review.</p>
            @endif
        </section>
    </aside>
</div>
@endsection
