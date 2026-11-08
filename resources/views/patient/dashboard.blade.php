@extends('layouts.app')

@section('title', 'Patient Dashboard | Medify')

@section('content')
<div class="mx-auto max-w-7xl px-6 py-10">

    <div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <p class="text-sm font-medium text-blue-700">PATIENT PORTAL</p>
            <h1 class="mt-1 text-3xl font-bold text-slate-900">
                Welcome, {{ auth()->user()->name }}!
            </h1>
            <p class="mt-2 text-slate-500">Here's an overview of your appointments.</p>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="rounded-xl border border-slate-300 bg-white px-5 py-2.5 font-semibold text-slate-700 hover:bg-slate-100">
                Log out
            </button>
        </form>
    </div>

    <div class="mb-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Pending appointments</p>
            <p class="mt-3 text-3xl font-bold text-amber-600">{{ $counts['pending'] }}</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Approved appointments</p>
            <p class="mt-3 text-3xl font-bold text-green-600">{{ $counts['approved'] }}</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Total appointments</p>
            <p class="mt-3 text-3xl font-bold text-blue-700">{{ $counts['total'] }}</p>
        </div>

    </div>

    <div class="mb-8 grid gap-4 sm:grid-cols-2">
        <a href="{{ route('patient.doctors.index') }}"
            class="rounded-2xl bg-blue-700 p-6 text-white transition hover:bg-blue-800">
            <h2 class="text-lg font-bold">Find a doctor</h2>
            <p class="mt-2 text-sm text-blue-100">Browse available doctors and their services.</p>
            <p class="mt-4 text-sm font-semibold">View doctors &rarr;</p>
        </a>

        <a href="{{ route('patient.appointments.create') }}"
            class="rounded-2xl border border-slate-200 bg-white p-6 transition hover:border-blue-300 hover:shadow-sm">
            <h2 class="text-lg font-bold text-slate-900">Book an appointment</h2>
            <p class="mt-2 text-sm text-slate-500">Schedule your next visit with a doctor.</p>
            <p class="mt-4 text-sm font-semibold text-blue-700">Book now &rarr;</p>
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-col justify-between gap-3 border-b border-slate-200 px-6 py-5 sm:flex-row sm:items-center">
            <div>
                <h2 class="text-xl font-bold text-slate-900">Upcoming appointments</h2>
                <p class="mt-1 text-sm text-slate-500">Your next scheduled visits.</p>
            </div>

            <a href="{{ route('patient.appointments.index') }}" class="text-sm font-semibold text-blue-700 hover:underline">
                View all appointments &rarr;
            </a>
        </div>

        <div class="p-6">
            @forelse ($upcoming as $a)
                <div class="flex flex-col justify-between gap-3 border-b border-slate-100 py-5 last:border-0 sm:flex-row sm:items-center">
                    <div>
                        <p class="font-semibold text-slate-900">
                            {{ $a->doctor->user->name }}
                        </p>
                        <p class="mt-1 text-sm text-slate-500">
                            {{ $a->service->service_name }}
                        </p>
                    </div>

                    <div class="sm:text-right">
                        <p class="font-medium text-slate-700">
                            {{ $a->appointment_date->format('M d, Y') }}
                        </p>
                        <p class="mt-1 text-sm text-slate-500">
                            {{ \Carbon\Carbon::parse($a->appointment_time)->format('h:i A') }}
                        </p>
                        <span class="mt-2 inline-block rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">
                            {{ ucfirst($a->status) }}
                        </span>
                    </div>
                </div>
            @empty
                <div class="py-10 text-center">
                    <p class="font-medium text-slate-700">No upcoming appointments</p>
                    <p class="mt-2 text-sm text-slate-500">Your scheduled appointments will appear here.</p>
                    <a href="{{ route('patient.appointments.create') }}" class="mt-4 inline-block font-semibold text-blue-700 hover:underline">
                        Book an appointment
                    </a>
                </div>
            @endforelse
        </div>
    </div>

</div>
@endsection