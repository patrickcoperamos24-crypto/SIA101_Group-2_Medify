@extends('layouts.admin')
@section('title', 'Appointments')
@section('content')
@php
    $current = request('status');
    $keep = request()->except('status', 'page');
    $statuses = [null => 'All', 'pending' => 'Pending', 'approved' => 'Approved', 'completed' => 'Completed', 'cancelled' => 'Cancelled', 'rejected' => 'Rejected'];
    $bar = ['pending' => 'bg-amber-400', 'approved' => 'bg-emerald-500', 'completed' => 'bg-brand-500', 'cancelled' => 'bg-slate-300', 'rejected' => 'bg-rose-500'];
    $tones = ['pending' => 'amber', 'approved' => 'green', 'rejected' => 'rose', 'cancelled' => 'slate', 'completed' => 'brand'];
    $filtered = request()->hasAny(['status', 'doctor_id', 'date']) && collect(request()->only(['status', 'doctor_id', 'date']))->filter()->isNotEmpty();
@endphp

<x-page-header title="Appointment records" subtitle="Review every booking in the clinic. Filter by status, doctor or date.">
    <span class="rounded-xl bg-white px-4 py-2 text-sm font-semibold text-slate-600 shadow-card ring-1 ring-brand-100/70">
        {{ $appointments->total() }} {{ \Illuminate\Support\Str::plural('appointment', $appointments->total()) }}{{ $filtered ? ' found' : '' }}
    </span>
</x-page-header>

{{-- Status overview (links reuse the existing ?status= filter) --}}
<nav class="no-scrollbar -mx-1 mb-4 flex gap-2 overflow-x-auto px-1 pb-1" aria-label="Filter by status">
    @foreach ($statuses as $key => $label)
        <a href="{{ route('admin.appointments.index', $key ? array_merge($keep, ['status' => $key]) : $keep) }}"
            @class([
                'tab-pill shrink-0',
                'tab-pill-on' => ($current ?: null) === ($key ?: null),
                'tab-pill-off' => ($current ?: null) !== ($key ?: null),
            ])>
            @if ($key)<span class="size-2 rounded-full {{ $bar[$key] }}"></span>@endif
            {{ $label }}
        </a>
    @endforeach
</nav>

{{-- Filters --}}
<form method="GET" action="{{ route('admin.appointments.index') }}">
    <x-icon name="search" class="size-5 text-brand-600" />
    <select name="status">
        <option value="">All statuses</option>
        @foreach (['pending', 'approved', 'rejected', 'cancelled', 'completed'] as $s)
            <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
        @endforeach
    </select>
    <select name="doctor_id">
        <option value="">All doctors</option>
        @foreach ($doctors as $d)
            <option value="{{ $d->id }}" @selected(request('doctor_id') == $d->id)>{{ $d->user->name }}</option>
        @endforeach
    </select>
    <input type="date" name="date" value="{{ request('date') }}">
    <button>Filter</button>
    <a href="{{ route('admin.appointments.index') }}">Reset</a>
</form>

{{-- Records --}}
<div class="mt-5 space-y-3">
    @forelse ($appointments as $a)
        <article class="card card-hover relative overflow-hidden !p-0">
            <span class="absolute inset-y-0 left-0 w-1.5 {{ $bar[$a->status] ?? 'bg-slate-300' }}"></span>
            <div class="grid items-center gap-x-5 gap-y-4 p-4 pl-6 sm:p-5 sm:pl-7 lg:grid-cols-[auto_minmax(0,1.1fr)_minmax(0,1.1fr)_minmax(0,0.9fr)_auto]">

                <div class="flex items-center gap-4">
                    <x-date-tile :date="$a->appointment_date" :tone="$tones[$a->status] ?? 'brand'" />
                    <div class="lg:hidden">
                        <p class="font-extrabold text-slate-900">{{ \Carbon\Carbon::parse($a->appointment_time)->format('h:i A') }}</p>
                        <x-status-badge :status="$a->status" class="mt-1" />
                    </div>
                </div>

                <div class="flex min-w-0 items-center gap-3">
                    <x-patient-photo :patient="$a->patient" size="size-11" />
                    <div class="min-w-0">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Patient</p>
                        <p class="truncate font-bold text-slate-900">{{ $a->patient->user->name }}</p>
                    </div>
                </div>

                <div class="flex min-w-0 items-center gap-3">
                    <x-doctor-photo :doctor="$a->doctor" size="size-11" />
                    <div class="min-w-0">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Doctor</p>
                        <p class="truncate font-bold text-slate-900">{{ $a->doctor->user->name }}</p>
                    </div>
                </div>

                <div class="min-w-0">
                    <p class="hidden font-extrabold text-slate-900 lg:block">{{ \Carbon\Carbon::parse($a->appointment_time)->format('h:i A') }}</p>
                    <p class="truncate text-sm text-slate-500">{{ $a->service->service_name }}</p>
                    <div class="mt-1.5 hidden lg:block"><x-status-badge :status="$a->status" /></div>
                    @if ($a->reason)
                        <p class="mt-1.5 text-xs text-slate-500"><span class="font-semibold">Reason:</span> {{ $a->reason }}</p>
                    @endif
                </div>

                <div class="lg:justify-self-end">
                    @if (in_array($a->status, ['pending', 'approved']))
                        <div class="relative" x-data="{ open: false }" @keydown.escape.window="open = false">
                            <button type="button" @click="open = !open" :aria-expanded="open" class="btn btn-sm btn-danger">
                                Cancel <x-icon name="chevron-down" class="size-3.5" />
                            </button>
                            <form method="POST" action="{{ route('admin.appointments.cancel', $a) }}" x-cloak x-show="open" @click.outside="open = false"
                                x-transition:enter="transition duration-150 ease-out" x-transition:enter-start="-translate-y-1 scale-95 opacity-0" x-transition:enter-end="translate-y-0 scale-100 opacity-100"
                                class="absolute right-0 z-20 mt-2 w-72 origin-top-right space-y-3 rounded-2xl bg-white p-4 shadow-lift ring-1 ring-brand-100">
                                @csrf @method('PATCH')
                                <p class="!m-0 text-sm font-bold text-slate-900">Cancel this appointment?</p>
                                <input name="reason" placeholder="Reason (optional)" class="field !py-2">
                                <button onclick="return confirm('Cancel this appointment?')" class="btn btn-danger btn-sm w-full !py-2.5">Confirm cancellation</button>
                            </form>
                        </div>
                    @else
                        <span class="text-xs font-medium text-slate-400">No actions</span>
                    @endif
                </div>
            </div>
        </article>
    @empty
        <div class="card">
            <x-empty-state icon="calendar" title="No appointments found"
                :text="$filtered ? 'No appointments match these filters.' : 'Appointments will appear here once patients start booking.'">
                @if ($filtered)<a href="{{ route('admin.appointments.index') }}" class="btn btn-outline">Reset filters</a>@endif
            </x-empty-state>
        </div>
    @endforelse
</div>

{{ $appointments->links() }}
@endsection
