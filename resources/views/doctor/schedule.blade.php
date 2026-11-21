@extends('layouts.doctor')
@section('title', 'My schedule')
@section('content')
@php
    // Presentation only: group the schedules the controller already supplies by weekday.
    $byDay = $schedules->sortBy('start_time')->groupBy('available_day');
    $toMin = fn ($t) => ((int) substr($t, 0, 2)) * 60 + (int) substr($t, 3, 2);
    $scaleStart = 6 * 60;   // 06:00
    $scaleEnd = 22 * 60;    // 22:00
    $range = $scaleEnd - $scaleStart;
    $totalMinutes = $schedules->sum(fn ($s) => max(0, $toMin($s->end_time) - $toMin($s->start_time)));
    $daysOn = $byDay->keys()->intersect($days)->count();
    $todayName = now()->format('l');
    $ticks = [6, 9, 12, 15, 18, 21];
@endphp

<div x-data="{ day: @js(old('available_day', $days[0] ?? '')) }">

    <x-page-header title="My schedule"
        subtitle="Set the days and hours patients can book you. Appointments are booked in 30-minute slots.">
        <a href="#add-availability" class="btn btn-primary lg:hidden"><x-icon name="plus-circle" class="size-5" /> Add availability</a>
    </x-page-header>

    {{-- Overview --}}
    <div class="mb-6 grid gap-4 sm:grid-cols-3">
        <x-stat-tile label="Days available" :value="$daysOn" tone="blue" icon="calendar" :delay="0" />
        <x-stat-tile label="Availability periods" :value="$schedules->count()" tone="amber" icon="clock" :delay="80" />
        <div class="animate-fade-up rounded-3xl bg-green-50 p-5 ring-1 ring-green-100" style="animation-delay: 160ms">
            <div class="flex items-start justify-between gap-3">
                <div class="text-sm font-semibold text-green-700">Hours per week</div>
                <span class="flex size-9 items-center justify-center rounded-xl bg-white/80 text-green-700 shadow-xs"><x-icon name="check-circle" class="size-5" /></span>
            </div>
            <div class="mt-3 text-4xl font-extrabold tracking-tight text-green-700">{{ rtrim(rtrim(number_format($totalMinutes / 60, 1), '0'), '.') }}<span class="ml-1 text-lg font-bold">h</span></div>
        </div>
    </div>

    <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_20rem]">

        {{-- ================= Weekly grid ================= --}}
        <section class="card !p-0 overflow-hidden">
            <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-6 py-5">
                <div>
                    <h2 class="!m-0 text-lg font-extrabold text-slate-900">Weekly availability</h2>
                    <p class="text-sm text-slate-500">Shaded bars show when patients can book you (06:00 – 22:00).</p>
                </div>
            </div>

            {{-- Hour scale --}}
            <div class="hidden border-b border-slate-100 bg-slate-50/70 py-2 pr-6 text-[11px] font-semibold text-slate-400 sm:grid sm:grid-cols-[8.5rem_minmax(0,1fr)]">
                <span></span>
                <div class="relative h-4">
                    @foreach ($ticks as $h)
                        <span class="absolute -translate-x-1/2" style="left: {{ (($h * 60 - $scaleStart) / $range) * 100 }}%">{{ sprintf('%02d:00', $h) }}</span>
                    @endforeach
                </div>
            </div>

            <div class="divide-y divide-slate-100">
                @foreach ($days as $dayName)
                    @php $rows = $byDay->get($dayName, collect()); @endphp
                    <div class="grid gap-x-4 gap-y-3 px-6 py-4 transition hover:bg-brand-50/30 sm:grid-cols-[7.5rem_minmax(0,1fr)] sm:items-center">

                        <div class="flex items-center justify-between sm:block">
                            <div>
                                <p class="font-extrabold text-slate-900">{{ $dayName }}</p>
                                @if ($dayName === $todayName)<p class="text-[11px] font-bold uppercase tracking-wider text-brand-600">Today</p>@endif
                            </div>
                            <span class="mt-1 inline-flex items-center gap-1.5 rounded-full px-2 py-0.5 text-[11px] font-bold ring-1 ring-inset {{ $rows->isNotEmpty() ? 'bg-green-50 text-green-700 ring-green-200' : 'bg-slate-100 text-slate-500 ring-slate-200' }}">
                                <span class="size-1.5 rounded-full {{ $rows->isNotEmpty() ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>{{ $rows->isNotEmpty() ? 'Available' : 'Off' }}
                            </span>
                        </div>

                        <div class="min-w-0">
                            {{-- Timeline --}}
                            <div class="relative h-7 overflow-hidden rounded-lg bg-slate-100">
                                @foreach ($ticks as $h)
                                    <span class="absolute inset-y-0 w-px bg-white/80" style="left: {{ (($h * 60 - $scaleStart) / $range) * 100 }}%"></span>
                                @endforeach
                                @foreach ($rows as $s)
                                    @php
                                        $l = max(0, min(100, (($toMin($s->start_time) - $scaleStart) / $range) * 100));
                                        $w = max(1.5, min(100 - $l, (($toMin($s->end_time) - $toMin($s->start_time)) / $range) * 100));
                                    @endphp
                                    <span class="absolute inset-y-1 rounded-md bg-linear-to-r from-brand-500 to-brand-700 shadow-sm"
                                        style="left: {{ $l }}%; width: {{ $w }}%" title="{{ substr($s->start_time, 0, 5) }} – {{ substr($s->end_time, 0, 5) }}"></span>
                                @endforeach
                            </div>

                            {{-- Periods + actions --}}
                            <div class="mt-2.5 flex flex-wrap items-center gap-2">
                                @forelse ($rows as $s)
                                    <form method="POST" action="{{ route('doctor.schedule.destroy', $s) }}"
                                        class="inline-flex items-center gap-1 rounded-full bg-brand-50 py-1 pl-3 pr-1 text-xs font-bold text-brand-800 ring-1 ring-brand-100">
                                        @csrf @method('DELETE')
                                        {{ substr($s->start_time, 0, 5) }} – {{ substr($s->end_time, 0, 5) }}
                                        <button type="submit" onclick="return confirm('Remove this schedule?')" aria-label="Remove {{ $dayName }} {{ substr($s->start_time, 0, 5) }} schedule"
                                            class="flex size-6 items-center justify-center rounded-full text-brand-500 transition hover:bg-rose-100 hover:text-rose-600">
                                            <x-icon name="x" class="size-3.5" stroke="2.4" />
                                        </button>
                                    </form>
                                @empty
                                    <span class="text-xs text-slate-400">Not available for bookings</span>
                                @endforelse
                                <a href="#add-availability" @click="day = @js($dayName)"
                                    class="ml-auto inline-flex items-center gap-1 rounded-full px-2.5 py-1 text-xs font-bold text-brand-700 ring-1 ring-brand-200 transition hover:bg-brand-50">
                                    <x-icon name="plus-circle" class="size-3.5" /> Add
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            @if ($schedules->isEmpty())
                <div class="border-t border-slate-100">
                    <x-empty-state icon="clock" title="No schedule yet" text="Add your first availability so patients can start booking you." />
                </div>
            @endif
        </section>

        {{-- ================= Add availability (same form, fields and route) ================= --}}
        <aside id="add-availability" class="scroll-mt-24 lg:sticky lg:top-24">
            <section class="card">
                <div class="mb-5 flex items-center gap-3">
                    <span class="flex size-10 items-center justify-center rounded-xl bg-brand-50 text-brand-700"><x-icon name="plus-circle" /></span>
                    <div>
                        <h2 class="!m-0 text-lg font-extrabold text-slate-900">Add availability</h2>
                        <p class="text-xs text-slate-500">Choose a day and time range.</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('doctor.schedule.store') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label for="available_day" class="field-label">Day</label>
                        <select id="available_day" name="available_day" x-model="day" required class="field">
                            @foreach ($days as $dayName)
                                <option value="{{ $dayName }}" @selected(old('available_day') === $dayName)>{{ $dayName }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="start_time" class="field-label">From</label>
                            <input id="start_time" type="time" name="start_time" value="{{ old('start_time') }}" required class="field">
                        </div>
                        <div>
                            <label for="end_time" class="field-label">To</label>
                            <input id="end_time" type="time" name="end_time" value="{{ old('end_time') }}" required class="field">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-full">Add availability</button>
                </form>

                <p class="mt-4 rounded-xl bg-brand-50/70 px-3.5 py-3 text-xs leading-relaxed text-slate-500">
                    Patients can only book 30-minute slots inside the periods you add here.
                </p>
            </section>
        </aside>
    </div>
</div>
@endsection
