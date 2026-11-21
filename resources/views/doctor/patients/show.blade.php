@extends('layouts.doctor')
@section('title', $patient->user->name)
@section('content')
@php $tones = ['pending' => 'amber', 'approved' => 'green', 'rejected' => 'rose', 'cancelled' => 'slate', 'completed' => 'brand']; @endphp

<x-page-header :title="$patient->user->name"
    :subtitle="($patient->birth_date ? $patient->birth_date->age.' years old' : 'Age not provided').($patient->sex ? ' · '.ucfirst($patient->sex) : '')"
    :back="route('doctor.patients.index')" back-label="Back to my patients" />

<div class="grid items-start gap-6 lg:grid-cols-[20rem_minmax(0,1fr)]">

    {{-- Patient profile --}}
    <aside class="space-y-6 lg:sticky lg:top-24">
        <section class="card overflow-hidden !p-0">
            <div class="h-20 bg-linear-to-br from-brand-600 to-brand-900"></div>
            <div class="-mt-12 px-6 pb-6">
                <x-patient-photo :patient="$patient" size="size-24" rounded="rounded-3xl" text="text-4xl" class="ring-4 ring-white" />
                <h2 class="!mb-0 !mt-3 text-xl font-extrabold text-slate-900">{{ $patient->user->name }}</h2>

                <h3 class="!mb-3 !mt-6 text-xs font-bold uppercase tracking-wider text-slate-400">Contact information</h3>
                <dl class="space-y-3.5 text-sm">
                    <div class="flex gap-3"><dt class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-brand-700"><x-icon name="envelope" class="size-4" /></dt><dd class="min-w-0 break-words font-semibold text-slate-800">{{ $patient->user->email }}</dd></div>
                    <div class="flex gap-3"><dt class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-brand-700"><x-icon name="user" class="size-4" /></dt><dd class="font-semibold text-slate-800">{{ $patient->phone ?: 'Not provided' }}</dd></div>
                    <div class="flex gap-3"><dt class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-brand-700"><x-icon name="home" class="size-4" /></dt><dd class="font-semibold text-slate-800">{{ $patient->address ?: 'Not provided' }}</dd></div>
                    <div class="flex gap-3"><dt class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-brand-700"><x-icon name="calendar" class="size-4" /></dt><dd class="font-semibold text-slate-800">{{ $patient->birth_date?->format('M d, Y') ?? 'Date of birth not provided' }}</dd></div>
                </dl>
            </div>
        </section>
        <p class="rounded-2xl bg-brand-50/70 px-4 py-3 text-xs leading-relaxed text-slate-500 ring-1 ring-brand-100">
            You can see this profile because the patient booked with you. Only your own appointments with them are listed.
        </p>
    </aside>

    {{-- History --}}
    <div class="min-w-0 space-y-6">
        <div class="grid gap-4 sm:grid-cols-3">
            <x-stat-tile label="Completed visits" :value="$summary['completed']" tone="green" icon="check-circle" :delay="0" />
            <x-stat-tile label="Upcoming" :value="$summary['upcoming']" tone="blue" icon="calendar" :delay="80" />
            <x-stat-tile label="All with you" :value="$summary['total']" tone="rose" icon="document" :delay="160" />
        </div>

        <section class="card">
            <h2 class="!mb-5 !mt-0 text-lg font-extrabold text-slate-900">Appointment history</h2>
            @forelse ($appointments as $a)
                <div class="relative flex gap-4 pb-5 last:pb-0">
                    @unless ($loop->last)<span class="absolute left-[1.65rem] top-14 h-[calc(100%-3rem)] w-px bg-brand-100"></span>@endunless
                    <x-date-tile :date="$a->appointment_date" :tone="$tones[$a->status] ?? 'brand'" class="relative z-10" />
                    <div class="min-w-0 flex-1 rounded-2xl bg-slate-50 p-4">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <p class="font-extrabold text-slate-900">{{ $a->service->service_name }}</p>
                            <x-status-badge :status="$a->status" />
                        </div>
                        <p class="mt-0.5 text-sm text-slate-500">{{ $a->appointment_date->format('l') }} &middot; {{ \Carbon\Carbon::parse($a->appointment_time)->format('h:i A') }}</p>
                        @if ($a->notes)
                            <p class="mt-2.5 rounded-xl bg-white px-3 py-2 text-sm text-slate-600"><span class="font-semibold text-slate-700">Patient's notes:</span> {{ $a->notes }}</p>
                        @endif
                        @if ($a->reason)
                            <p class="mt-2 text-xs text-slate-500"><span class="font-semibold">Reason:</span> {{ $a->reason }}</p>
                        @endif
                    </div>
                </div>
            @empty
                <x-empty-state icon="calendar" title="No appointments yet" />
            @endforelse
        </section>
    </div>
</div>
@endsection
