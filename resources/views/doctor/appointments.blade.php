@extends('layouts.doctor')
@section('title', 'Appointments')
@section('content')
@php
    $current = request('status');
    $filters = [
        [null, 'All', 'calendar'],
        ['pending', 'Pending', 'clock'],
        ['approved', 'Approved', 'check-circle'],
        ['completed', 'Completed', 'shield'],
        ['rejected', 'Rejected', 'x'],
        ['cancelled', 'Cancelled', 'x'],
    ];
    $tones = ['pending' => 'amber', 'approved' => 'green', 'rejected' => 'rose', 'cancelled' => 'slate', 'completed' => 'brand'];
    $grouped = $appointments->getCollection()->groupBy(fn ($a) => $a->appointment_date->format('Y-m-d'));
    $dayLabel = function ($key) {
        $d = \Carbon\Carbon::parse($key);
        if ($d->isToday()) return 'Today';
        if ($d->isTomorrow()) return 'Tomorrow';
        if ($d->isYesterday()) return 'Yesterday';
        return $d->format('l');
    };
@endphp

<x-page-header title="Appointments"
    subtitle="Review requests, approve or reject them, and mark finished visits as completed.">
    <span class="rounded-xl bg-white px-4 py-2 text-sm font-semibold text-slate-600 shadow-card ring-1 ring-brand-100/70">
        {{ $appointments->total() }} {{ \Illuminate\Support\Str::plural('result', $appointments->total()) }}
    </span>
</x-page-header>

{{-- Status filter --}}
<nav class="no-scrollbar -mx-1 mb-6 flex gap-2 overflow-x-auto px-1 pb-1" aria-label="Filter by status">
    @foreach ($filters as [$key, $label, $icon])
        <a href="{{ $key ? route('doctor.appointments.index', ['status' => $key]) : route('doctor.appointments.index') }}"
            @class([
                'tab-pill shrink-0',
                'tab-pill-on' => ($current ?: null) === $key,
                'tab-pill-off' => ($current ?: null) !== $key,
            ])>
            <x-icon :name="$icon" class="size-4" /> {{ $label }}
        </a>
    @endforeach
</nav>

@forelse ($grouped as $date => $items)
    <section class="mb-7">
        <div class="mb-3 flex items-center gap-3">
            <h2 class="!m-0 text-sm font-extrabold uppercase tracking-wider text-slate-500">{{ $dayLabel($date) }}</h2>
            <span class="text-sm text-slate-400">{{ \Carbon\Carbon::parse($date)->format('F j, Y') }}</span>
            <span class="h-px flex-1 bg-slate-200"></span>
        </div>

        <div class="space-y-3">
            @foreach ($items as $a)
                <article class="card card-hover flex flex-wrap items-center gap-x-5 gap-y-4 !p-4 sm:!p-5">
                    <div class="w-20 shrink-0 text-center">
                        <div class="text-lg font-extrabold leading-none text-slate-900">{{ \Carbon\Carbon::parse($a->appointment_time)->format('h:i') }}</div>
                        <div class="mt-1 text-[11px] font-bold uppercase text-slate-400">{{ \Carbon\Carbon::parse($a->appointment_time)->format('A') }}</div>
                    </div>

                    <a href="{{ route('doctor.patients.show', $a->patient) }}" class="group flex min-w-0 flex-1 basis-60 items-center gap-3.5 hover:no-underline">
                        <x-patient-photo :patient="$a->patient" size="size-12" />
                        <div class="min-w-0">
                            <p class="truncate font-extrabold text-slate-900 transition group-hover:text-brand-700">{{ $a->patient->user->name }}</p>
                            <p class="truncate text-sm text-slate-500">{{ $a->service->service_name }}</p>
                            @if ($a->notes)
                                <p class="mt-1 line-clamp-2 text-xs text-slate-500"><span class="font-semibold text-slate-600">Patient note:</span> {{ $a->notes }}</p>
                            @endif
                        </div>
                    </a>

                    <div class="flex flex-col items-start gap-1 sm:items-end">
                        <x-status-badge :status="$a->status" />
                        @if ($a->reason)
                            <p class="max-w-56 text-xs text-slate-500 sm:text-right">{{ $a->reason }}</p>
                        @endif
                    </div>

                    {{-- Actions --}}
                    @if ($a->status === 'pending')
                        <div class="flex w-full flex-wrap items-center justify-end gap-2 border-t border-slate-100 pt-4" x-data="{ reject: false }">
                            <form method="POST" action="{{ route('doctor.appointments.reject', $a) }}" x-show="reject" x-cloak x-transition
                                class="flex w-full flex-wrap items-center gap-2 sm:w-auto">
                                @csrf @method('PATCH')
                                <input name="reason" placeholder="Reason for rejecting" required class="field !w-full sm:!w-64 !py-2">
                                <button class="btn btn-sm btn-danger !py-2.5">Confirm reject</button>
                                <button type="button" @click="reject = false" class="btn btn-sm btn-outline !py-2.5">Back</button>
                            </form>
                            <div class="flex gap-2" x-show="!reject">
                                <button type="button" @click="reject = true" class="btn btn-sm btn-danger !py-2.5">Reject</button>
                                <form method="POST" action="{{ route('doctor.appointments.approve', $a) }}">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-sm btn-primary !py-2.5"><x-icon name="check" class="size-4" /> Approve</button>
                                </form>
                            </div>
                        </div>
                    @elseif ($a->status === 'approved')
                        <div class="flex w-full justify-end border-t border-slate-100 pt-4">
                            <form method="POST" action="{{ route('doctor.appointments.complete', $a) }}">
                                @csrf @method('PATCH')
                                <button class="btn btn-sm btn-soft !py-2.5"><x-icon name="check-circle" class="size-4" /> Mark completed</button>
                            </form>
                        </div>
                    @endif
                </article>
            @endforeach
        </div>
    </section>
@empty
    <div class="card">
        <x-empty-state icon="calendar" title="No appointments found"
            :text="$current ? 'There are no '.$current.' appointments right now.' : 'Appointments booked with you will appear here.'">
            @if ($current)<a href="{{ route('doctor.appointments.index') }}" class="btn btn-outline">Show all appointments</a>@endif
        </x-empty-state>
    </div>
@endforelse

{{ $appointments->links() }}
@endsection
