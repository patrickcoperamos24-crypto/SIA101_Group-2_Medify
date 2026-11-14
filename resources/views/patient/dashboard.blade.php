@extends('layouts.patient')

@section('title', 'Dashboard | Medify')

@section('content')
<div class="mx-auto max-w-7xl px-5 py-8 sm:px-8">

    <div class="mb-8">
        <p class="text-sm font-semibold text-blue-700">{{ now()->format('l, F j') }}</p>
        <h1 class="mt-1 text-3xl font-extrabold tracking-tight text-slate-900">
            Welcome back, {{ explode(' ', auth()->user()->name)[0] }}
        </h1>
        <p class="mt-2 text-slate-500">Here is everything about your visits in one place.</p>
    </div>

    <div class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_22rem]">

        {{-- Main column --}}
        <div class="min-w-0 space-y-6">

            <div class="grid gap-4 sm:grid-cols-3">
                <x-stat-tile label="Pending" :value="$counts['pending']" tone="amber" :delay="0" />
                <x-stat-tile label="Approved" :value="$counts['approved']" tone="green" :delay="80" />
                <x-stat-tile label="All appointments" :value="$counts['total']" tone="blue" :delay="160" />
            </div>

        {{-- Doctors: auto-scrolling showcase --}}
        @php
            $showcase = collect();
            while ($doctors->isNotEmpty() && $showcase->count() < 6) {
                $showcase = $showcase->concat($doctors);
                }
                $todayName = now()->format('l');
                $tints = ['bg-emerald-50', 'bg-rose-50', 'bg-blue-50', 'bg-amber-50'];
            @endphp

        <section>
            <div class="mb-3 flex items-center justify-between">
                <h2 class="text-lg font-extrabold text-slate-900">Meet our doctors</h2>
                <a href="{{ route('patient.doctors.index') }}" class="text-sm font-semibold text-blue-700 hover:underline">View all</a>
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
                                       <article class="w-56 shrink-0 rounded-3xl {{ $tints[$i % 4] }} p-4 transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                                           <div class="rounded-2xl bg-white/70 pt-3">
                                               <x-doctor-avatar :seed="$d->id" class="animate-float mx-auto size-28"
                                                   style="animation-delay: -{{ $i * 1.3 }}s" />
                                       </div>
                                            <h3 class="mt-3 font-extrabold text-slate-900">{{ $d->user->name }}</h3>
                                            <p class="text-sm text-slate-600">{{ $d->specialization }}</p>

                                            @if ($availableToday)
                                                <p class="mt-2 flex items-center gap-2 text-xs font-semibold text-emerald-700">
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
                                                class="mt-3 inline-flex rounded-xl bg-white px-4 py-2 text-sm font-bold text-blue-700 shadow-sm transition hover:bg-blue-700 hover:text-white">
                                                Book now
                                            </a>
                                        </article>
                                    @endforeach
                                </div>
                            @endforeach
                        </div>
                    </div>
                @else
                    <p class="text-sm text-slate-500">No doctors available yet.</p>
                @endif
            </section>

            {{-- Upcoming schedule --}}
            <section class="rounded-3xl bg-white p-6 shadow-sm">
                <div class="mb-3 flex items-center justify-between">
                    <h2 class="text-lg font-extrabold text-slate-900">Upcoming schedule</h2>
                    <a href="{{ route('patient.appointments.index') }}" class="text-sm font-semibold text-blue-700 hover:underline">View all</a>
                </div>

                @forelse ($upcoming as $a)
                    <a href="{{ route('patient.appointments.index') }}"
                        class="group flex items-center gap-4 rounded-2xl p-3 transition hover:bg-slate-50">
                        <span class="flex size-11 shrink-0 items-center justify-center rounded-full bg-blue-50 font-bold text-blue-700">
                            {{ strtoupper(substr(str_replace('Dr. ', '', $a->doctor->user->name), 0, 1)) }}
                        </span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate font-bold text-slate-900">{{ $a->doctor->user->name }}</p>
                            <p class="truncate text-sm text-slate-500">
                                {{ $a->service->service_name }} &middot; {{ $a->appointment_date->format('M d') }},
                                {{ \Carbon\Carbon::parse($a->appointment_time)->format('h:i A') }}
                            </p>
                        </div>
                        <x-status-badge :status="$a->status" />
                        <span class="text-xl text-slate-300 transition group-hover:translate-x-1">&rsaquo;</span>
                    </a>
                @empty
                    <div class="py-10 text-center">
                        <p class="font-bold text-slate-800">No upcoming appointments</p>
                        <p class="mt-1 text-sm text-slate-500">Your scheduled visits will appear here.</p>
                        <a href="{{ route('patient.appointments.create') }}"
                            class="mt-4 inline-flex rounded-xl bg-blue-700 px-5 py-2.5 text-sm font-bold text-white transition hover:bg-blue-800">
                            Book an appointment
                        </a>
                    </div>
                @endforelse
            </section>
        </div>

        {{-- Side column --}}
        <aside class="space-y-6">

            {{-- Calendar --}}
            <section x-data="calendar(@js($calendar))" class="rounded-3xl bg-white p-6 shadow-sm">
                <div class="mb-4 flex items-center justify-between">
                    <h2 class="font-extrabold text-slate-900" x-text="title"></h2>
                    <div class="flex gap-1">
                        <button type="button" @click="prev()" aria-label="Previous month"
                            class="flex size-8 items-center justify-center rounded-full text-slate-500 transition hover:bg-slate-100">&lsaquo;</button>
                        <button type="button" @click="next()" aria-label="Next month"
                            class="flex size-8 items-center justify-center rounded-full text-slate-500 transition hover:bg-slate-100">&rsaquo;</button>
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
                                    class="relative flex size-9 items-center justify-center rounded-full font-semibold transition"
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
                        <div class="rounded-xl bg-blue-50 px-3 py-2 text-sm">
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

            {{-- Illustration card --}}
            <section class="relative overflow-hidden rounded-3xl bg-blue-700 p-6 text-white shadow-lg shadow-blue-700/25">
                <div class="relative z-10 max-w-[11rem]">
                    <h3 class="text-lg font-extrabold leading-snug">Your health, on schedule.</h3>
                    <p class="mt-2 text-sm text-blue-100">Book a visit in under a minute.</p>
                    <a href="{{ route('patient.appointments.create') }}"
                        class="mt-4 inline-flex rounded-xl bg-white px-4 py-2 text-sm font-bold text-blue-700 transition hover:bg-blue-50">
                        Book now
                    </a>
                </div>

                <span class="animate-float absolute right-5 top-5 flex size-14 items-center justify-center rounded-2xl bg-white/15 backdrop-blur">
                    <svg class="size-7" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                    </svg>
                </span>
                <span class="animate-float absolute bottom-6 right-24 flex size-11 items-center justify-center rounded-xl bg-white/15 backdrop-blur" style="animation-delay: -2s">
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </span>
                <span class="animate-float absolute bottom-5 right-6 flex size-12 items-center justify-center rounded-2xl bg-white/15 backdrop-blur" style="animation-delay: -4s">
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                    </svg>
                </span>
            </section>
        </aside>
    </div>
</div>
@endsection