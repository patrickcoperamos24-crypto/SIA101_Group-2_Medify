@extends('layouts.patient')

@section('title', 'Our Doctors | Medify')

@section('content')
@php
    $weekDays = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
    $todayName = now()->format('l');
    $specialties = $doctors->pluck('specialization')->filter()->unique()->values();
@endphp
<div class="mx-auto max-w-7xl px-4 py-8 sm:px-8" x-data="{ q: '', spec: '', shown: {{ $doctors->count() }} }">

    <x-page-header eyebrow="Meet our medical team" title="Find your doctor"
        subtitle="Browse our healthcare professionals, check when they are available, and book a visit."
        :back="route('patient.dashboard')" back-label="Back to Dashboard" />

    @if ($doctors->count())
        {{-- Search + specialty filter (client-side, over the doctors listed below) --}}
        <div class="card mb-6 flex flex-col gap-4 !p-4 sm:!p-5">
            <div class="relative">
                <x-icon name="search" class="pointer-events-none absolute left-4 top-1/2 size-5 -translate-y-1/2 text-slate-400" />
                <input type="search" x-model="q" placeholder="Search by doctor name or specialty" aria-label="Search doctors" class="field !pl-12">
            </div>
            @if ($specialties->count() > 1)
                <div class="flex flex-wrap items-center gap-2" role="group" aria-label="Filter by specialty">
                    <button type="button" @click="spec = ''" class="tab-pill" :class="spec === '' ? 'tab-pill-on' : 'tab-pill-off'">All specialties</button>
                    @foreach ($specialties as $sp)
                        <button type="button" @click="spec = spec === @js($sp) ? '' : @js($sp)" class="tab-pill"
                            :class="spec === @js($sp) ? 'tab-pill-on' : 'tab-pill-off'">{{ $sp }}</button>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
            @foreach ($doctors as $doctor)
                @php
                    $byDay = $doctor->schedules->groupBy('available_day');
                    $availableToday = $byDay->has($todayName);
                    $haystack = strtolower($doctor->user->name.' '.$doctor->specialization);
                @endphp
                <article x-data="{ name: @js($haystack), sp: @js($doctor->specialization) }"
                    x-show="(spec === '' || spec === sp) && (q.trim() === '' || name.includes(q.trim().toLowerCase()))"
                    x-transition.opacity
                    class="group flex flex-col overflow-hidden rounded-3xl bg-white shadow-card ring-1 ring-brand-100/70 transition duration-300 hover:-translate-y-1 hover:shadow-lift">

                    {{-- Profile --}}
                    <div class="flex items-center gap-4 bg-linear-to-br from-brand-50 to-amber-50/60 p-5">
                        <x-doctor-photo :doctor="$doctor" size="size-20" rounded="rounded-3xl" bg="bg-white" />
                        <div class="min-w-0 flex-1">
                            <h2 class="truncate text-lg font-extrabold text-slate-900">{{ $doctor->user->name }}</h2>
                            <p class="mt-0.5 text-sm font-semibold text-brand-700">{{ $doctor->specialization }}</p>
                            @if ($availableToday)
                                <p class="mt-2 inline-flex items-center gap-1.5 rounded-full bg-green-50 px-2.5 py-1 text-xs font-semibold text-green-700 ring-1 ring-inset ring-green-200">
                                    <span class="relative flex size-1.5"><span class="absolute inline-flex size-full animate-ping rounded-full bg-emerald-400 opacity-75"></span><span class="relative inline-flex size-1.5 rounded-full bg-emerald-500"></span></span>
                                    Available today
                                </p>
                            @elseif ($doctor->schedules->isNotEmpty())
                                <p class="mt-2 inline-flex rounded-full bg-white px-2.5 py-1 text-xs font-semibold text-slate-500 ring-1 ring-inset ring-slate-200">Not in today</p>
                            @endif
                        </div>
                    </div>

                    {{-- Weekly availability --}}
                    <div class="flex-1 p-5">
                        <h3 class="!m-0 text-xs font-bold uppercase tracking-wider text-slate-400">Weekly availability</h3>

                        @if ($doctor->schedules->count())
                            <div class="mt-3 grid grid-cols-7 gap-1.5 text-center">
                                @foreach ($weekDays as $wd)
                                    <span @class([
                                        'rounded-lg py-1.5 text-[11px] font-bold',
                                        'bg-brand-700 text-white' => $byDay->has($wd),
                                        'bg-slate-100 text-slate-400' => ! $byDay->has($wd),
                                    ]) title="{{ $wd }}">{{ substr($wd, 0, 1) }}</span>
                                @endforeach
                            </div>
                            <ul class="mt-4 space-y-2">
                                @foreach ($weekDays as $wd)
                                    @if ($byDay->has($wd))
                                        <li class="flex items-center justify-between gap-3 text-sm">
                                            <span class="font-semibold text-slate-700">{{ $wd }}</span>
                                            <span class="text-right text-slate-500">
                                                {{ $byDay[$wd]->map(fn ($s) => substr($s->start_time, 0, 5).' – '.substr($s->end_time, 0, 5))->implode(', ') }}
                                            </span>
                                        </li>
                                    @endif
                                @endforeach
                            </ul>
                        @else
                            <p class="mt-3 rounded-xl bg-slate-50 px-4 py-3 text-sm text-slate-500">No schedule available yet.</p>
                        @endif
                    </div>

                    <div class="p-5 pt-0">
                        <a href="{{ route('patient.appointments.create', ['doctor_id' => $doctor->id]) }}" class="btn btn-primary w-full !py-3">
                            Book an appointment <x-icon name="arrow-right" class="size-4" />
                        </a>
                    </div>
                </article>
            @endforeach
        </div>

        <p class="mt-6 text-center text-xs text-slate-400">{{ $doctors->count() }} {{ \Illuminate\Support\Str::plural('doctor', $doctors->count()) }} on our team</p>
    @else
        <div class="card"><x-empty-state icon="heart" title="No doctors available" text="Please check back later for available doctors." /></div>
    @endif
</div>
@endsection
