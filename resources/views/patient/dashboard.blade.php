@extends('layouts.patient')

@section('title', 'Dashboard | Medify')

@section('content')
@php
    $first = explode(' ', auth()->user()->name)[0];
    $next = $upcoming->first();
    $hour = (int) now()->format('G');
    $greeting = $hour < 12 ? 'Good morning' : ($hour < 18 ? 'Good afternoon' : 'Good evening');

    $quick = [
        ['Find a doctor', 'patient.doctors.index', 'heart', 'bg-green-50 text-green-700'],
        ['Book appointment', 'patient.appointments.create', 'plus-circle', 'bg-brand-50 text-brand-700'],
        ['My appointments', 'patient.appointments.index', 'calendar', 'bg-amber-50 text-amber-700'],
        ['My profile', 'patient.profile.edit', 'user', 'bg-rose-50 text-rose-600'],
    ];
@endphp
<div class="mx-auto max-w-7xl px-4 py-8 sm:px-8">

    <div class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_22rem]">

        {{-- ================= Main column ================= --}}
        <div class="min-w-0 space-y-6">

            {{-- Welcome + next appointment --}}
            <section class="relative overflow-hidden rounded-[2rem] bg-linear-to-br from-brand-700 via-brand-800 to-brand-950 p-6 text-white shadow-lift sm:p-8">
                <span class="pointer-events-none absolute -right-12 -top-12 size-56 rounded-full bg-white/10"></span>
                <span class="pointer-events-none absolute -bottom-20 left-1/3 size-48 rounded-full bg-brand-400/20 blur-2xl"></span>

                <div class="relative">
                    <p class="text-sm font-semibold text-brand-200">{{ now()->format('l, F j') }}</p>
                    <h1 class="mt-1 text-3xl font-extrabold tracking-tight sm:text-4xl">{{ $greeting }}, {{ $first }}!</h1>
                    <p class="mt-2 max-w-md text-sm text-brand-100">Take care of your health, one appointment at a time.</p>
                </div>

                <div class="relative mt-6">
                    @if ($next)
                        <div class="rounded-3xl bg-white/12 p-4 ring-1 ring-white/20 backdrop-blur sm:p-5">
                            <p class="text-xs font-bold uppercase tracking-[0.14em] text-brand-200">Your next appointment</p>
                            <div class="mt-3 flex flex-wrap items-center gap-4">
                                <x-doctor-photo :doctor="$next->doctor" size="size-16" rounded="rounded-2xl" bg="bg-white/80" />
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-lg font-extrabold">{{ $next->doctor->user->name }}</p>
                                    <p class="text-sm text-brand-100">{{ $next->doctor->specialization }} &middot; {{ $next->service->service_name }}</p>
                                    <p class="mt-1.5 flex flex-wrap items-center gap-x-4 gap-y-1 text-sm font-semibold">
                                        <span class="inline-flex items-center gap-1.5"><x-icon name="calendar" class="size-4" /> {{ $next->appointment_date->format('D, M j, Y') }}</span>
                                        <span class="inline-flex items-center gap-1.5"><x-icon name="clock" class="size-4" /> {{ \Carbon\Carbon::parse($next->appointment_time)->format('h:i A') }}</span>
                                    </p>
                                </div>
                                <div class="flex flex-col items-start gap-3 sm:items-end">
                                    <x-status-badge :status="$next->status" class="!bg-white !ring-white/0" />
                                    <a href="{{ route('patient.appointments.index') }}" class="btn btn-sm bg-white text-brand-800 hover:bg-brand-50">View details <x-icon name="arrow-right" class="size-4" /></a>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="flex flex-wrap items-center gap-4 rounded-3xl bg-white/12 p-5 ring-1 ring-white/20 backdrop-blur">
                            <span class="flex size-14 items-center justify-center rounded-2xl bg-white/20"><x-icon name="calendar" class="size-7" /></span>
                            <div class="min-w-0 flex-1">
                                <p class="text-lg font-extrabold">No upcoming appointments</p>
                                <p class="text-sm text-brand-100">Book a visit in under a minute.</p>
                            </div>
                            <a href="{{ route('patient.appointments.create') }}" class="btn bg-white text-brand-800 hover:bg-brand-50">Book appointment <x-icon name="arrow-right" class="size-4" /></a>
                        </div>
                    @endif
                </div>
            </section>

            {{-- Appointment summary --}}
            <div class="grid gap-4 sm:grid-cols-3">
                <x-stat-tile label="Pending" :value="$counts['pending']" tone="amber" icon="clock" :delay="0" />
                <x-stat-tile label="Approved" :value="$counts['approved']" tone="green" icon="check-circle" :delay="80" />
                <x-stat-tile label="All appointments" :value="$counts['total']" tone="blue" icon="calendar" :delay="160" />
            </div>

            {{-- Upcoming schedule --}}
            <section class="card">
                <div class="mb-4 flex items-center justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-extrabold text-slate-900">Upcoming schedule</h2>
                        <p class="text-sm text-slate-500">Your next visits at a glance.</p>
                    </div>
                    <a href="{{ route('patient.appointments.index') }}" class="link-arrow">View all <x-icon name="arrow-right" class="size-4" /></a>
                </div>

                @forelse ($upcoming as $a)
                    <a href="{{ route('patient.appointments.index') }}"
                        class="group flex items-center gap-4 rounded-2xl p-3 transition duration-200 hover:bg-brand-50/60">
                        <x-date-tile :date="$a->appointment_date" />
                        <div class="min-w-0 flex-1">
                            <p class="truncate font-bold text-slate-900">{{ $a->doctor->user->name }}</p>
                            <p class="truncate text-sm text-slate-500">
                                {{ $a->service->service_name }} &middot; {{ \Carbon\Carbon::parse($a->appointment_time)->format('h:i A') }}
                            </p>
                        </div>
                        <x-status-badge :status="$a->status" />
                        <x-icon name="chevron-right" class="size-5 text-slate-300 transition group-hover:translate-x-1 group-hover:text-brand-600" />
                    </a>
                    @if (! $loop->last)<div class="mx-3 border-t border-slate-100"></div>@endif
                @empty
                    <x-empty-state icon="calendar" title="Nothing scheduled" text="Your scheduled visits will appear here.">
                        <a href="{{ route('patient.appointments.create') }}" class="btn btn-primary">Book an appointment</a>
                    </x-empty-state>
                @endforelse
            </section>
        </div>

        {{-- ================= Side column ================= --}}
        <aside class="space-y-6">

            {{-- Calendar --}}
            <section x-data="calendar(@js($calendar))" class="card">
                <div class="mb-4 flex items-center justify-between">
                    <h2 class="font-extrabold text-slate-900" x-text="title"></h2>
                    <div class="flex gap-1">
                        <button type="button" @click="prev()" aria-label="Previous month"
                            class="flex size-8 items-center justify-center rounded-full text-slate-500 transition hover:bg-brand-50 hover:text-brand-700"><x-icon name="chevron-left" class="size-4" /></button>
                        <button type="button" @click="next()" aria-label="Next month"
                            class="flex size-8 items-center justify-center rounded-full text-slate-500 transition hover:bg-brand-50 hover:text-brand-700"><x-icon name="chevron-right" class="size-4" /></button>
                    </div>
                </div>

                <div class="grid grid-cols-7 text-center text-xs font-semibold text-slate-400">
                    @foreach (['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'] as $dayName)
                        <div class="py-2">{{ $dayName }}</div>
                    @endforeach
                </div>

                <div class="grid grid-cols-7 gap-y-1 text-center text-sm">
                    <template x-for="(cell, i) in cells" :key="i">
                        <div class="flex justify-center">
                            <template x-if="cell">
                                <button type="button" @click="selected = (selected === cell.iso ? null : cell.iso)"
                                    class="relative flex size-9 items-center justify-center rounded-full font-semibold transition duration-200 hover:scale-105"
                                    :class="{
                                        'bg-blue-700 text-white shadow-md shadow-blue-700/30': isToday(cell.iso),
                                        'bg-blue-50 text-blue-700': !isToday(cell.iso) && cell.events.length,
                                        'text-slate-600 hover:bg-slate-100': !isToday(cell.iso) && !cell.events.length,
                                        'ring-2 ring-blue-700': selected === cell.iso
                                    }">
                                    <span x-text="cell.day"></span>
                                    <span x-show="cell.events.length" class="absolute bottom-1 size-1 rounded-full"
                                        :class="isToday(cell.iso) ? 'bg-white' : 'bg-blue-700'"></span>
                                </button>
                            </template>
                        </div>
                    </template>
                </div>

                <div x-show="selected" x-cloak x-transition class="mt-4 space-y-2">
                    <template x-for="e in selectedEvents" :key="e.date + e.time + e.doctor">
                        <div class="rounded-xl bg-brand-50 px-3 py-2 text-sm">
                            <span class="font-bold text-slate-900" x-text="e.doctor"></span>
                            <span class="text-slate-500" x-text="'· ' + e.time + ' · ' + e.status"></span>
                        </div>
                    </template>
                    <p x-show="!selectedEvents.length" class="text-sm text-slate-400">No appointments on this day.</p>
                </div>

                <p class="mt-4 flex items-center gap-2 text-xs text-slate-400">
                    <span class="size-2 rounded-full bg-blue-700"></span> Days with your appointments
                </p>
            </section>

            {{-- Quick links --}}
            <section class="card">
                <h2 class="mb-3 text-lg font-extrabold text-slate-900">Quick links</h2>
                <div class="grid grid-cols-2 gap-3">
                    @foreach ($quick as [$label, $route, $icon, $tone])
                        <a href="{{ route($route) }}" class="group flex flex-col items-start gap-3 rounded-2xl bg-slate-50 p-3.5 transition duration-200 hover:-translate-y-0.5 hover:bg-white hover:shadow-card hover:ring-1 hover:ring-brand-100">
                            <span class="flex size-10 items-center justify-center rounded-xl {{ $tone }} transition group-hover:scale-110"><x-icon :name="$icon" /></span>
                            <span class="text-sm font-bold leading-tight text-slate-800">{{ $label }}</span>
                        </a>
                    @endforeach
                </div>
            </section>
        </aside>
    </div>

    {{-- ================= Doctors showcase ================= --}}
    @php
        $showcase = collect();
        while ($doctors->isNotEmpty() && $showcase->count() < 6) {
            $showcase = $showcase->concat($doctors);
        }
        $todayName = now()->format('l');
        $tints = ['bg-green-50', 'bg-rose-50', 'bg-brand-50', 'bg-amber-50'];
    @endphp

    <section class="mt-6">
        <div class="mb-3 flex items-center justify-between">
            <div>
                <h2 class="text-lg font-extrabold text-slate-900">Meet our doctors</h2>
                <p class="text-sm text-slate-500">See who is available and book in a tap.</p>
            </div>
            <a href="{{ route('patient.doctors.index') }}" class="link-arrow">View all <x-icon name="arrow-right" class="size-4" /></a>
        </div>

        @if ($showcase->isNotEmpty())
            <div class="overflow-hidden [-webkit-mask-image:linear-gradient(to_right,transparent,black_5%,black_95%,transparent)] [mask-image:linear-gradient(to_right,transparent,black_5%,black_95%,transparent)] motion-reduce:overflow-x-auto">
                <div class="flex w-max animate-marquee py-2 hover:[animation-play-state:paused] motion-reduce:animate-none"
                    style="animation-duration: {{ $showcase->count() * 6 }}s">
                    @foreach ([0, 1] as $copy)
                        <div class="flex gap-5 pr-5" @if ($copy) aria-hidden="true" @endif>
                            @foreach ($showcase as $i => $d)
                                @php
                                    $availableToday = $d->schedules->contains('available_day', $todayName);
                                    $days = $d->schedules->pluck('available_day')->unique()->map(fn ($x) => substr($x, 0, 3))->implode(', ');
                                @endphp
                                <article class="w-56 shrink-0 rounded-3xl {{ $tints[$i % 4] }} p-4 transition duration-300 hover:-translate-y-1 hover:shadow-lift">
                                    <x-doctor-photo :doctor="$d" size="h-36 w-full" rounded="rounded-2xl" bg="bg-white/70"
                                        :float="true" :delay="$i * 1.3" />

                                    <h3 class="mt-3 font-extrabold text-slate-900">{{ $d->user->name }}</h3>
                                    <p class="text-sm text-slate-600">{{ $d->specialization }}</p>

                                    @if ($availableToday)
                                        <p class="mt-2 flex items-center gap-2 text-xs font-semibold text-green-700">
                                            <span class="relative flex size-2">
                                                <span class="absolute inline-flex size-full animate-ping rounded-full bg-emerald-400 opacity-75"></span>
                                                <span class="relative inline-flex size-2 rounded-full bg-emerald-500"></span>
                                            </span>
                                            Available today
                                        </p>
                                    @else
                                        <p class="mt-2 text-xs font-semibold text-slate-500">{{ $days ?: 'No schedule yet' }}</p>
                                    @endif

                                    <a href="{{ route('patient.appointments.create', ['doctor_id' => $d->id]) }}"
                                        @if ($copy) tabindex="-1" @endif
                                        class="btn btn-sm mt-3 bg-white text-brand-700 shadow-xs hover:bg-brand-700 hover:text-white">
                                        Book now
                                    </a>
                                </article>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </div>
        @else
            <div class="card"><x-empty-state icon="heart" title="No doctors available yet" class="!py-8" /></div>
        @endif
    </section>
</div>
@endsection
