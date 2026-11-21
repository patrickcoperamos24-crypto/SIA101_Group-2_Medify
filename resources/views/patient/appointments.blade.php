@extends('layouts.patient')

@section('title', 'My Appointments | Medify')

@section('content')
@php
    $today = today();
    $isUpcoming = fn ($a) => in_array($a->status, ['pending', 'approved']) && $a->appointment_date->gte($today);
    $upcomingCount = $appointments->filter($isUpcoming)->count();
    $pastCount = $appointments->count() - $upcomingCount;
    $tones = ['pending' => 'amber', 'approved' => 'green', 'rejected' => 'rose', 'cancelled' => 'slate', 'completed' => 'brand'];
@endphp
<div class="mx-auto max-w-5xl px-4 py-8 sm:px-8" x-data="{ tab: '{{ $upcomingCount > 0 || $appointments->count() === 0 ? 'upcoming' : 'past' }}' }">

    <x-page-header eyebrow="Patient portal" title="My appointments"
        subtitle="Track upcoming visits, review your history and manage requests."
        :back="route('patient.dashboard')" back-label="Back to Dashboard">
        <a href="{{ route('patient.appointments.create') }}" class="btn btn-primary btn-lg">
            <x-icon name="plus-circle" class="size-5" /> Book an appointment
        </a>
    </x-page-header>

    @if ($errors->any())
        <div class="mb-6 flex items-start gap-3 rounded-2xl border border-rose-200 bg-rose-50 px-5 py-4 text-sm text-rose-600">
            <x-icon name="warning" class="mt-0.5 size-5" />
            <div>
                <p class="mb-1.5 font-bold">Please check the following:</p>
                <ul class="list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    @if ($appointments->count())
        {{-- Tabs --}}
        <div class="mb-5 inline-flex rounded-2xl bg-white p-1.5 shadow-card ring-1 ring-brand-100/70" role="tablist">
            @foreach ([['upcoming', 'Upcoming', $upcomingCount], ['past', 'Past', $pastCount], ['all', 'All', $appointments->count()]] as [$key, $label, $count])
                <button type="button" role="tab" @click="tab = '{{ $key }}'" :aria-selected="tab === '{{ $key }}'"
                    class="flex items-center gap-2 rounded-xl px-4 py-2 text-sm font-semibold transition duration-200"
                    :class="tab === '{{ $key }}' ? 'bg-brand-700 text-white shadow-md shadow-brand-700/25' : 'text-slate-600 hover:bg-brand-50'">
                    {{ $label }}
                    <span class="rounded-full px-1.5 text-xs font-bold" :class="tab === '{{ $key }}' ? 'bg-white/20' : 'bg-slate-100 text-slate-500'">{{ $count }}</span>
                </button>
            @endforeach
        </div>

        <div class="space-y-3">
            @foreach ($appointments as $a)
                @php $group = $isUpcoming($a) ? 'upcoming' : 'past'; @endphp
                <article x-show="tab === 'all' || tab === '{{ $group }}'" x-transition.opacity
                    @class([
                        'card card-hover flex flex-wrap items-center gap-4 !p-4 sm:!p-5',
                        'border-l-4 border-l-brand-500' => $group === 'upcoming',
                    ])>
                    <x-date-tile :date="$a->appointment_date" :tone="$tones[$a->status] ?? 'brand'" />

                    <div class="min-w-0 flex-1 basis-56">
                        <div class="flex items-center gap-3">
                            <x-doctor-photo :doctor="$a->doctor" size="size-11" rounded="rounded-xl" />
                            <div class="min-w-0">
                                <p class="truncate font-extrabold text-slate-900">{{ $a->doctor->user->name }}</p>
                                <p class="truncate text-sm text-slate-500">{{ $a->doctor->specialization }}</p>
                            </div>
                        </div>
                        <p class="mt-2.5 flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-slate-600">
                            <span class="inline-flex items-center gap-1.5"><x-icon name="clock" class="size-4 text-slate-400" /> {{ \Carbon\Carbon::parse($a->appointment_time)->format('h:i A') }}</span>
                            <span class="inline-flex items-center gap-1.5"><x-icon name="sparkles" class="size-4 text-slate-400" /> {{ $a->service->service_name }}</span>
                        </p>
                        @if ($a->reason)
                            <p class="mt-2 rounded-xl bg-slate-50 px-3 py-2 text-xs text-slate-500"><span class="font-semibold text-slate-600">Reason:</span> {{ $a->reason }}</p>
                        @endif
                    </div>

                    <div class="flex w-full items-center justify-between gap-3 sm:w-auto sm:flex-col sm:items-end">
                        <x-status-badge :status="$a->status" />
                        @if (in_array($a->status, ['pending', 'approved']))
                            <form method="POST" action="{{ route('patient.appointments.cancel', $a) }}"
                                onsubmit="return confirm('Cancel this appointment?')">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-danger">Cancel appointment</button>
                            </form>
                        @else
                            <span class="text-xs font-medium text-slate-400">No action needed</span>
                        @endif
                    </div>
                </article>
            @endforeach

            {{-- Per-tab empty states --}}
            @if ($upcomingCount === 0)
                <div x-show="tab === 'upcoming'" x-cloak class="card">
                    <x-empty-state icon="calendar" title="No upcoming appointments" text="Visits you book will show up here.">
                        <a href="{{ route('patient.appointments.create') }}" class="btn btn-primary">Book an appointment</a>
                    </x-empty-state>
                </div>
            @endif
            @if ($pastCount === 0)
                <div x-show="tab === 'past'" x-cloak class="card">
                    <x-empty-state icon="clock" title="No past appointments yet" text="Completed, cancelled and rejected visits are kept here." />
                </div>
            @endif
        </div>
    @else
        <div class="card">
            <x-empty-state icon="calendar" title="No appointments yet" text="Your appointment history will appear here once you book a visit.">
                <a href="{{ route('patient.appointments.create') }}" class="btn btn-primary">Book your first appointment</a>
            </x-empty-state>
        </div>
    @endif

    <div class="mt-6">
        {{ $appointments->links() }}
    </div>
</div>
@endsection
