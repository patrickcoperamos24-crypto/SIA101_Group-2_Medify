
@extends('layouts.patient')

@section('title', 'Our Doctors | Medify')

@section('content')
<div class="mx-auto max-w-7xl px-6 py-10">

    <div class="mb-10">
        <a href="{{ route('patient.dashboard') }}"
            class="text-sm font-semibold text-blue-700 hover:text-blue-900">
            &larr; Back to Dashboard
        </a>

        <div class="mt-6 max-w-2xl">
            <p class="text-sm font-semibold uppercase tracking-wider text-blue-700">Meet Our Medical Team</p>
            <h1 class="mt-2 text-3xl font-bold text-slate-900">Find Your Doctor</h1>
            <p class="mt-3 leading-relaxed text-slate-500">
                Meet our healthcare professionals and find the right doctor for your needs.
                Choose a doctor to view their schedule and book an appointment.
            </p>
        </div>
    </div>

    @if ($doctors->count())
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($doctors as $doctor)
                <div class="group overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:border-blue-200 hover:shadow-lg">

                    <div class="h-2 bg-blue-700"></div>

                    <div class="p-6">
                        <div class="flex items-center gap-4">
                            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-blue-50 text-xl font-bold text-blue-700">
                                {{ strtoupper(substr($doctor->user->name, 0, 1)) }}
                            </div>

                            <div class="min-w-0">
                                <h2 class="truncate text-lg font-bold text-slate-900">
                                    {{ $doctor->user->name }}
                                </h2>
                                <p class="mt-1 text-sm font-medium text-blue-700">
                                    {{ $doctor->specialization }}
                                </p>
                            </div>
                        </div>

                        <div class="mt-6 border-t border-slate-100 pt-5">
                            <div class="flex items-center justify-between">
                                <h3 class="text-sm font-bold text-slate-800">Weekly Schedule</h3>
                                <span class="rounded-full bg-green-50 px-2.5 py-1 text-xs font-semibold text-green-700">
                                    Available
                                </span>
                            </div>

                            @if ($doctor->schedules->count())
                                <ul class="mt-4 space-y-3">
                                    @foreach ($doctor->schedules as $s)
                                        <li class="flex items-center justify-between gap-3 text-sm">
                                            <span class="font-medium text-slate-700">{{ $s->available_day }}</span>
                                            <span class="text-right text-slate-500">
                                                {{ substr($s->start_time, 0, 5) }}
                                                – {{ substr($s->end_time, 0, 5) }}
                                            </span>
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <p class="mt-4 text-sm text-slate-500">No schedule available.</p>
                            @endif
                        </div>

                        <a href="{{ route('patient.appointments.create', ['doctor_id' => $doctor->id]) }}"
                            class="mt-6 flex w-full items-center justify-center rounded-xl bg-blue-700 px-4 py-3 text-sm font-semibold text-white transition hover:bg-blue-800">
                            Book an Appointment &rarr;
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="rounded-2xl border border-slate-200 bg-white px-6 py-16 text-center">
            <h2 class="text-lg font-bold text-slate-900">No doctors available</h2>
            <p class="mt-2 text-sm text-slate-500">Please check back later for available doctors.</p>
        </div>
    @endif

</div>
@endsection

