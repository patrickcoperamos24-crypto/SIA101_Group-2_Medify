
@extends('layouts.patient')

@section('title', 'Book an Appointment | Medify')

@section('content')
<div class="mx-auto max-w-5xl px-6 py-10">

    <div class="mb-8">
        <a href="{{ route('patient.dashboard') }}"
            class="text-sm font-semibold text-blue-700 hover:text-blue-900">
            &larr; Back to Dashboard
        </a>

        <p class="mt-6 text-sm font-semibold uppercase tracking-wider text-blue-700">
            Patient Portal
        </p>
        <h1 class="mt-2 text-3xl font-bold text-slate-900">Book an Appointment</h1>
        <p class="mt-2 text-slate-500">
            Choose your preferred doctor, date, time, and medical service.
        </p>
    </div>

    @if ($errors->any())
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
            <p class="mb-2 font-semibold">Please correct the following errors:</p>
            <ul class="list-inside list-disc space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-200 bg-blue-50/60 px-6 py-6 sm:px-8">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-700 text-xl text-white">
                    +
                </div>
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Schedule Your Visit</h2>
                    <p class="mt-1 text-sm text-slate-500">Complete the steps below to request an appointment.</p>
                </div>
            </div>
        </div>

        <div class="p-6 sm:p-8">

            {{-- Step 1: Choose doctor and date --}}
            <div class="mb-8">
                <div class="mb-5 flex items-center gap-3">
                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-blue-700 text-sm font-bold text-white">1</span>
                    <div>
                        <h3 class="font-bold text-slate-900">Choose a Doctor and Date</h3>
                        <p class="text-sm text-slate-500">Select who you want to consult and your preferred date.</p>
                    </div>
                </div>

                <form method="GET" action="{{ route('patient.appointments.create') }}" class="space-y-5">
                    <div>
                        <label for="doctor_id" class="mb-2 block text-sm font-semibold text-slate-700">
                            Select Doctor
                        </label>
                        <select id="doctor_id" name="doctor_id" required
                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-800 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                            <option value="">Choose a doctor</option>
                            @foreach ($doctors as $d)
                                <option value="{{ $d->id }}"
                                    @selected(request('doctor_id') == $d->id)>
                                    {{ $d->user->name }} — {{ $d->specialization }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="appointment_date" class="mb-2 block text-sm font-semibold text-slate-700">
                            Preferred Date
                        </label>
                        <input id="appointment_date" type="date" name="appointment_date"
                            value="{{ request('appointment_date') }}"
                            min="{{ today()->toDateString() }}" required
                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-800 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                    </div>

                    <button type="submit"
                        class="w-full rounded-xl bg-blue-700 px-5 py-3 font-semibold text-white transition hover:bg-blue-800 sm:w-auto">
                        Check Available Times &rarr;
                    </button>
                </form>
            </div>

            @if ($slots !== null)
                <div class="my-8 border-t border-slate-200"></div>

                {{-- Step 2: Choose time and service --}}
                <div>
                    <div class="mb-5 flex items-center gap-3">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-blue-700 text-sm font-bold text-white">2</span>
                        <div>
                            <h3 class="font-bold text-slate-900">Select Time and Service</h3>
                            <p class="text-sm text-slate-500">Choose an available time slot and the service you need.</p>
                        </div>
                    </div>

                    @if (count($slots) === 0)
                        <div class="rounded-xl border border-amber-200 bg-amber-50 p-5">
                            <p class="font-semibold text-amber-800">No available time slots</p>
                            <p class="mt-1 text-sm text-amber-700">
                                This doctor has no available slots for your selected date. Try choosing another date.
                            </p>
                        </div>
                    @else
                        <div class="mb-6 rounded-xl bg-slate-50 p-4">
                            <p class="text-sm text-slate-500">Selected Doctor</p>
                            <p class="mt-1 font-bold text-slate-900">
                                {{ $selectedDoctor->user->name }}
                            </p>
                            <p class="mt-1 text-sm text-blue-700">
                                {{ $selectedDoctor->specialization }}
                            </p>
                        </div>

                        <form method="POST" action="{{ route('patient.appointments.store') }}" class="space-y-5">
                            @csrf

                            <input type="hidden" name="doctor_id" value="{{ $selectedDoctor->id }}">
                            <input type="hidden" name="appointment_date" value="{{ request('appointment_date') }}">

                            <div>
                                <label for="appointment_time" class="mb-2 block text-sm font-semibold text-slate-700">
                                    Available Time
                                </label>
                                <select id="appointment_time" name="appointment_time" required
                                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-800 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                                    <option value="">Choose a time slot</option>
                                    @foreach ($slots as $time)
                                        <option value="{{ $time }}" @selected(old('appointment_time') == $time)>
                                            {{ \Carbon\Carbon::parse($time)->format('h:i A') }}
                                        </option>
                                    @endforeach
                                </select>
                                <p class="mt-2 text-xs text-slate-500">Each appointment slot is 30 minutes.</p>
                            </div>

                            <div>
                                <label for="service_id" class="mb-2 block text-sm font-semibold text-slate-700">
                                    Medical Service
                                </label>
                                <select id="service_id" name="service_id" required
                                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-800 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                                    <option value="">Choose a service</option>
                                    @foreach ($services as $s)
                                        <option value="{{ $s->id }}" @selected(old('service_id') == $s->id)>
                                            {{ $s->service_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="notes" class="mb-2 block text-sm font-semibold text-slate-700">
                                    Additional Notes <span class="font-normal text-slate-400">(Optional)</span>
                                </label>
                                <textarea id="notes" name="notes" rows="4"
                                    placeholder="Tell us anything the doctor should know before your visit..."
                                    class="w-full resize-y rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100">{{ old('notes') }}</textarea>
                            </div>

                            <div class="flex flex-col gap-3 border-t border-slate-200 pt-6 sm:flex-row">
                                <button type="submit"
                                    class="rounded-xl bg-blue-700 px-6 py-3 font-semibold text-white transition hover:bg-blue-800">
                                    Request Appointment
                                </button>

                                <a href="{{ route('patient.appointments.index') }}"
                                    class="rounded-xl border border-slate-300 px-6 py-3 text-center font-semibold text-slate-700 transition hover:bg-slate-50">
                                    Cancel
                                </a>
                            </div>
                        </form>
                    @endif
                </div>
            @endif

        </div>
    </div>

    <p class="mt-5 text-center text-sm text-slate-400">
        Your appointment request will be submitted for confirmation.
    </p>
</div>
@endsection
