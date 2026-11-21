@extends('layouts.patient')

@section('title', 'Book an Appointment | Medify')

@section('content')
@php
    // Presentation-only lookups built from variables the controller already provides.
    $doctorMap = $doctors->mapWithKeys(fn ($d) => [$d->id => [
        'name' => $d->user->name,
        'spec' => $d->specialization,
        'photo' => $d->photo_url,
    ]]);

    // Weekly availability is shown only when the controller already eager-loaded it.
    $workdays = $doctors->filter(fn ($d) => $d->relationLoaded('schedules'))
        ->mapWithKeys(fn ($d) => [$d->id => $d->schedules->pluck('available_day')->unique()->values()]);

    $serviceMap = $services->mapWithKeys(fn ($s) => [$s->id => [
        'name' => $s->service_name,
        'price' => isset($s->price) ? number_format($s->price, 2) : null,
    ]]);

    $timeMap = collect($slots ?? [])->mapWithKeys(fn ($t) => [$t => \Carbon\Carbon::parse($t)->format('h:i A')]);

    $groups = collect($slots ?? [])->groupBy(function ($t) {
        $h = (int) \Carbon\Carbon::parse($t)->format('H');
        return $h < 12 ? 'Morning' : ($h < 17 ? 'Afternoon' : 'Evening');
    });
@endphp

<div class="mx-auto max-w-6xl px-4 py-8 sm:px-8"
    x-data="booking(@js([
        'editing' => $slots === null,
        'hasSlots' => $slots !== null,
        'doctor' => request('doctor_id'),
        'date' => request('appointment_date'),
        'time' => old('appointment_time'),
        'service' => old('service_id'),
        'doctors' => $doctorMap,
        'services' => $serviceMap,
        'times' => $timeMap,
        'workdays' => $workdays,
    ]))">

    <x-page-header eyebrow="Patient portal" title="Book an appointment"
        subtitle="Choose a doctor, a date and a time. Your request is sent to the clinic for confirmation."
        :back="route('patient.dashboard')" back-label="Back to Dashboard" />

    {{-- Progress --}}
    <ol class="mb-6 flex flex-wrap items-center gap-x-2 gap-y-3 text-sm font-semibold" aria-label="Booking progress">
        <template x-for="(step, i) in steps" :key="step.label">
            <li class="flex items-center gap-2">
                <span class="flex size-8 items-center justify-center rounded-full text-xs font-bold transition duration-300"
                    :class="step.done ? 'bg-brand-700 text-white shadow-md shadow-brand-700/30' : (step.current ? 'bg-brand-50 text-brand-700 ring-2 ring-brand-600' : 'bg-white text-slate-400 ring-1 ring-slate-300')">
                    <svg x-show="step.done" class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2.4" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                    <span x-show="!step.done" x-text="i + 1"></span>
                </span>
                <span :class="step.done || step.current ? 'text-brand-900' : 'text-slate-400'" x-text="step.label"></span>
                <span x-show="i < steps.length - 1" aria-hidden="true" class="mx-1 h-0.5 w-6 rounded-full sm:w-12" :class="step.done ? 'bg-brand-600' : 'bg-slate-200'"></span>
            </li>
        </template>
    </ol>

    @if ($errors->any())
        <div class="mb-6 flex items-start gap-3 rounded-2xl border border-rose-200 bg-rose-50 px-5 py-4 text-sm text-rose-600">
            <x-icon name="warning" class="mt-0.5 size-5" />
            <div>
                <p class="mb-1.5 font-bold">Please correct the following:</p>
                <ul class="list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_21rem]">

        {{-- ================= Selections ================= --}}
        <div class="min-w-0 space-y-6">

            {{-- Recap of doctor + date once times have been loaded --}}
            @if ($slots !== null)
                <section x-show="!editing" x-transition.opacity class="card flex flex-wrap items-center gap-4 !p-5">
                    <x-doctor-photo :doctor="$selectedDoctor" size="size-14" rounded="rounded-2xl" />
                    <div class="min-w-0 flex-1">
                        <p class="truncate font-extrabold text-slate-900">{{ $selectedDoctor->user->name }}</p>
                        <p class="text-sm font-medium text-brand-700">{{ $selectedDoctor->specialization }}</p>
                    </div>
                    <div class="flex items-center gap-2 rounded-xl bg-brand-50 px-3.5 py-2 text-sm font-semibold text-brand-800">
                        <x-icon name="calendar" class="size-4" />
                        <span x-text="dateLabel">{{ \Carbon\Carbon::parse(request('appointment_date'))->format('l, F j, Y') }}</span>
                    </div>
                    <button type="button" @click="editing = true" class="btn btn-sm btn-outline">Change doctor or date</button>
                </section>
            @endif

            {{-- Step 1 + 2: doctor and date (same GET form as before) --}}
            <form id="find-form" method="GET" action="{{ route('patient.appointments.create') }}"
                x-show="editing" x-transition.opacity class="space-y-6">

                <section class="card">
                    <div class="mb-5 flex items-start gap-3">
                        <span class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-700"><x-icon name="heart" /></span>
                        <div>
                            <h2 class="text-lg font-extrabold text-slate-900">Choose your doctor</h2>
                            <p class="text-sm text-slate-500">Pick who you would like to consult.</p>
                        </div>
                    </div>

                    @if ($doctors->count())
                        <div class="grid gap-3 sm:grid-cols-2">
                            @foreach ($doctors as $d)
                                <label class="group relative flex cursor-pointer items-center gap-3.5 rounded-2xl bg-white p-3.5 ring-1 ring-slate-200 transition duration-200 hover:-translate-y-0.5 hover:ring-brand-300 hover:shadow-card has-checked:bg-brand-50/60 has-checked:ring-2 has-checked:ring-brand-600 has-focus-visible:ring-2 has-focus-visible:ring-brand-400">
                                    <input type="radio" name="doctor_id" value="{{ $d->id }}" x-model="doctor" required class="sr-only">
                                    <x-doctor-photo :doctor="$d" size="size-14" rounded="rounded-2xl" />
                                    <span class="min-w-0 flex-1">
                                        <span class="block truncate font-bold text-slate-900">{{ $d->user->name }}</span>
                                        <span class="block truncate text-sm font-medium text-brand-700">{{ $d->specialization }}</span>
                                        @if ($d->relationLoaded('schedules') && $d->schedules->isNotEmpty())
                                            <span class="mt-1 block truncate text-xs text-slate-500">
                                                {{ $d->schedules->pluck('available_day')->unique()->map(fn ($x) => substr($x, 0, 3))->implode(' · ') }}
                                            </span>
                                        @endif
                                    </span>
                                    <span class="absolute right-3 top-3 flex size-5 items-center justify-center rounded-full bg-brand-700 text-white opacity-0 transition group-has-checked:opacity-100">
                                        <x-icon name="check" class="size-3" stroke="3" />
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    @else
                        <x-empty-state icon="heart" title="No doctors available" text="Please check back later." class="!py-8" />
                    @endif
                </section>

                <section class="card">
                    <div class="mb-5 flex items-start gap-3">
                        <span class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-700"><x-icon name="calendar" /></span>
                        <div>
                            <h2 class="text-lg font-extrabold text-slate-900">Pick a date</h2>
                            <p class="text-sm text-slate-500">
                                <span x-show="!doctor">Choose a doctor first, then a day that suits you.</span>
                                <span x-show="doctor" x-cloak>Days outside the doctor's usual weekly schedule are shown in a lighter tone.</span>
                            </p>
                        </div>
                    </div>

                    {{-- Same field name/value the controller already reads --}}
                    <input type="hidden" name="appointment_date" :value="date">

                    <div class="mx-auto max-w-sm rounded-2xl bg-brand-50/50 p-4 ring-1 ring-brand-100">
                        <div class="mb-3 flex items-center justify-between">
                            <h3 class="!m-0 font-extrabold text-slate-900" x-text="title"></h3>
                            <div class="flex gap-1">
                                <button type="button" @click="prev()" :disabled="!canPrev" aria-label="Previous month"
                                    class="flex size-8 items-center justify-center rounded-full text-slate-500 transition hover:bg-white hover:text-brand-700 disabled:opacity-30 disabled:hover:bg-transparent"><x-icon name="chevron-left" class="size-4" /></button>
                                <button type="button" @click="next()" aria-label="Next month"
                                    class="flex size-8 items-center justify-center rounded-full text-slate-500 transition hover:bg-white hover:text-brand-700"><x-icon name="chevron-right" class="size-4" /></button>
                            </div>
                        </div>
                        <div class="grid grid-cols-7 text-center text-[11px] font-bold uppercase tracking-wider text-slate-400">
                            @foreach (['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'] as $dayName)
                                <div class="py-1.5">{{ $dayName }}</div>
                            @endforeach
                        </div>
                        <div class="grid grid-cols-7 gap-y-1 text-center text-sm">
                            <template x-for="(cell, i) in cells" :key="i">
                                <div class="flex justify-center">
                                    <template x-if="cell">
                                        <button type="button" @click="pick(cell)" :disabled="cell.past" :aria-pressed="date === cell.iso"
                                            class="relative flex size-9 items-center justify-center rounded-full font-semibold transition duration-150"
                                            :class="{
                                                'bg-brand-700 text-white shadow-md shadow-brand-700/30': date === cell.iso,
                                                'cursor-not-allowed text-slate-300': cell.past,
                                                'text-slate-800 hover:bg-white hover:text-brand-700 hover:shadow-card': !cell.past && date !== cell.iso && worksOn(cell),
                                                'text-slate-400 hover:bg-white': !cell.past && date !== cell.iso && !worksOn(cell),
                                                'ring-1 ring-brand-300': cell.today && date !== cell.iso
                                            }">
                                            <span x-text="cell.day"></span>
                                        </button>
                                    </template>
                                </div>
                            </template>
                        </div>
                    </div>
                    <p class="mt-4 text-center text-sm font-semibold text-brand-800" x-show="date" x-cloak x-text="dateLabel"></p>
                </section>

                {{-- Fallback for the form being submitted without the sidebar button --}}
                <noscript><button type="submit" class="btn btn-primary">Check available times</button></noscript>
            </form>

            {{-- Step 3 / 4 / notes (POST form, unchanged fields) --}}
            @if ($slots !== null)
                <form id="book-form" method="POST" action="{{ route('patient.appointments.store') }}" class="space-y-6" x-show="!editing" x-transition.opacity>
                    @csrf
                    <input type="hidden" name="doctor_id" value="{{ $selectedDoctor->id }}">
                    <input type="hidden" name="appointment_date" value="{{ request('appointment_date') }}">

                    {{-- Time --}}
                    <section class="card">
                        <div class="mb-5 flex items-start gap-3">
                            <span class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-700"><x-icon name="clock" /></span>
                            <div>
                                <h2 class="text-lg font-extrabold text-slate-900">Select a time</h2>
                                <p class="text-sm text-slate-500">Each appointment slot is 30 minutes.</p>
                            </div>
                        </div>

                        @if (count($slots) === 0)
                            <div class="rounded-2xl border border-amber-200 bg-amber-50 p-5">
                                <p class="font-bold text-amber-800">No available time slots</p>
                                <p class="mt-1 text-sm text-amber-700">This doctor has no open slots on your selected date. Try another day.</p>
                                <button type="button" @click="editing = true" class="btn btn-sm btn-outline mt-3">Choose another date</button>
                            </div>
                        @else
                            <div class="space-y-5">
                                @foreach ($groups as $label => $times)
                                    <div>
                                        <p class="mb-2.5 text-xs font-bold uppercase tracking-wider text-slate-400">{{ $label }}</p>
                                        <div class="grid grid-cols-3 gap-2.5 sm:grid-cols-4">
                                            @foreach ($times as $time)
                                                <label class="cursor-pointer">
                                                    <input type="radio" name="appointment_time" value="{{ $time }}" x-model="time" required class="peer sr-only"
                                                        @checked(old('appointment_time') == $time)>
                                                    <span class="flex items-center justify-center rounded-xl bg-white px-2 py-2.5 text-sm font-semibold text-slate-700 ring-1 ring-slate-200 transition duration-150 hover:bg-brand-50 hover:ring-brand-300 peer-checked:bg-brand-700 peer-checked:text-white peer-checked:shadow-md peer-checked:shadow-brand-700/30 peer-checked:ring-brand-700 peer-focus-visible:ring-2 peer-focus-visible:ring-brand-400 active:scale-95">
                                                        {{ \Carbon\Carbon::parse($time)->format('h:i A') }}
                                                    </span>
                                                </label>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            @error('appointment_time')<p class="mt-3 text-sm font-semibold text-rose-600">{{ $message }}</p>@enderror
                        @endif
                    </section>

                    @if (count($slots) > 0)
                        {{-- Service --}}
                        <section class="card">
                            <div class="mb-5 flex items-start gap-3">
                                <span class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-700"><x-icon name="sparkles" /></span>
                                <div>
                                    <h2 class="text-lg font-extrabold text-slate-900">Medical service</h2>
                                    <p class="text-sm text-slate-500">What would you like to be seen for?</p>
                                </div>
                            </div>
                            <div class="grid gap-3 sm:grid-cols-2">
                                @foreach ($services as $s)
                                    <label class="group relative flex cursor-pointer items-center justify-between gap-3 rounded-2xl bg-white p-4 ring-1 ring-slate-200 transition duration-200 hover:ring-brand-300 hover:shadow-card has-checked:bg-brand-50/60 has-checked:ring-2 has-checked:ring-brand-600 has-focus-visible:ring-2 has-focus-visible:ring-brand-400">
                                        <input type="radio" name="service_id" value="{{ $s->id }}" x-model="service" required class="sr-only"
                                            @checked(old('service_id') == $s->id)>
                                        <span class="min-w-0">
                                            <span class="block font-bold text-slate-900">{{ $s->service_name }}</span>
                                            @if (isset($s->price))
                                                <span class="mt-0.5 block text-sm font-semibold text-brand-700">₱{{ number_format($s->price, 2) }}</span>
                                            @endif
                                        </span>
                                        <span class="flex size-5 shrink-0 items-center justify-center rounded-full bg-white ring-1 ring-slate-300 transition group-has-checked:bg-brand-700 group-has-checked:text-white group-has-checked:ring-brand-700">
                                            <x-icon name="check" class="size-3 opacity-0 transition group-has-checked:opacity-100" stroke="3" />
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                            @error('service_id')<p class="mt-3 text-sm font-semibold text-rose-600">{{ $message }}</p>@enderror
                        </section>

                        {{-- Notes --}}
                        <section class="card">
                            <label for="notes" class="text-lg font-extrabold text-slate-900">Notes for the doctor <span class="text-sm font-medium text-slate-400">(optional)</span></label>
                            <p class="mb-3 mt-0.5 text-sm text-slate-500">Share symptoms or anything the doctor should know beforehand.</p>
                            <textarea id="notes" name="notes" rows="4" placeholder="Tell us anything the doctor should know before your visit..."
                                class="field resize-y" @error('notes') aria-invalid="true" @enderror>{{ old('notes') }}</textarea>
                        </section>
                    @endif
                </form>
            @endif
        </div>

        {{-- ================= Summary ================= --}}
        <aside class="lg:sticky lg:top-6">
            <div class="card !p-0 overflow-hidden">
                <div class="bg-linear-to-br from-brand-700 to-brand-900 px-6 py-5 text-white">
                    <p class="text-xs font-bold uppercase tracking-[0.14em] text-brand-200">Appointment summary</p>
                    <p class="mt-1 text-lg font-extrabold">Your visit</p>
                </div>

                <dl class="divide-y divide-slate-100 px-6 text-sm">
                    <div class="flex items-start gap-3 py-4">
                        <dt class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-700"><x-icon name="heart" class="size-4" /></dt>
                        <dd class="min-w-0">
                            <p class="text-xs font-semibold text-slate-400">Doctor</p>
                            <p class="font-bold text-slate-900" x-text="doctorInfo ? doctorInfo.name : 'Not selected yet'" :class="doctorInfo ? '' : '!font-medium !text-slate-400'"></p>
                            <p class="text-xs font-medium text-brand-700" x-show="doctorInfo" x-text="doctorInfo ? doctorInfo.spec : ''"></p>
                        </dd>
                    </div>
                    <div class="flex items-start gap-3 py-4">
                        <dt class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-700"><x-icon name="calendar" class="size-4" /></dt>
                        <dd class="min-w-0">
                            <p class="text-xs font-semibold text-slate-400">Date</p>
                            <p class="font-bold text-slate-900" x-text="date ? dateLabel : 'Not selected yet'" :class="date ? '' : '!font-medium !text-slate-400'"></p>
                        </dd>
                    </div>
                    <div class="flex items-start gap-3 py-4">
                        <dt class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-700"><x-icon name="clock" class="size-4" /></dt>
                        <dd class="min-w-0">
                            <p class="text-xs font-semibold text-slate-400">Time</p>
                            <p class="font-bold text-slate-900" x-text="timeLabel || (hasSlots && !editing ? 'Pick a time slot' : 'Shown after you check times')" :class="timeLabel ? '' : '!font-medium !text-slate-400'"></p>
                        </dd>
                    </div>
                    <div class="flex items-start gap-3 py-4">
                        <dt class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-700"><x-icon name="sparkles" class="size-4" /></dt>
                        <dd class="min-w-0">
                            <p class="text-xs font-semibold text-slate-400">Service</p>
                            <p class="font-bold text-slate-900" x-text="serviceInfo ? serviceInfo.name : 'Not selected yet'" :class="serviceInfo ? '' : '!font-medium !text-slate-400'"></p>
                            <p class="text-xs font-semibold text-brand-700" x-show="serviceInfo && serviceInfo.price" x-text="serviceInfo && serviceInfo.price ? '₱' + serviceInfo.price : ''"></p>
                        </dd>
                    </div>
                </dl>

                <div class="space-y-3 border-t border-slate-100 bg-slate-50/60 p-6">
                    {{-- Stage 1: look up open times (submits the GET form) --}}
                    <button type="submit" form="find-form" x-show="editing" :disabled="!canCheck" class="btn btn-primary btn-lg w-full">
                        Check available times <x-icon name="arrow-right" class="size-4" />
                    </button>
                    @if ($slots !== null && count($slots) > 0)
                        {{-- Stage 2: confirm the booking (submits the POST form) --}}
                        <button type="submit" form="book-form" x-show="!editing" x-cloak :disabled="!canBook" class="btn btn-primary btn-lg w-full">
                            Request appointment <x-icon name="check" class="size-4" />
                        </button>
                    @endif
                    <p class="text-center text-xs leading-relaxed text-slate-500">
                        Your request will be submitted for confirmation. You will be notified once the doctor responds.
                    </p>
                    <a href="{{ route('patient.appointments.index') }}" class="btn btn-outline w-full">Cancel</a>
                </div>
            </div>
        </aside>
    </div>
</div>
@endsection
