@extends('layouts.patient')

@section('title', 'My Appointments | Medify')

@section('content')
<div class="mx-auto max-w-7xl px-6 py-10">

    <div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <a href="{{ route('patient.dashboard') }}"
                class="text-sm font-semibold text-blue-700 hover:text-blue-900">
                &larr; Back to Dashboard
            </a>
            <p class="mt-5 text-sm font-semibold uppercase tracking-wider text-blue-700">
                Patient Portal
            </p>
            <h1 class="mt-2 text-3xl font-bold text-slate-900">My Appointments</h1>
            <p class="mt-2 text-slate-500">Keep track of your scheduled visits and appointment requests.</p>
        </div>

        <a href="{{ route('patient.appointments.create') }}"
            class="inline-flex items-center justify-center rounded-xl bg-blue-700 px-5 py-3 font-semibold text-white shadow-sm transition hover:bg-blue-800">
            + Book an Appointment
        </a>
    </div>

    @if (session('success'))
        <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-sm font-medium text-green-800">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
            <p class="mb-2 font-semibold">Please check the following:</p>
            <ul class="list-inside list-disc space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-6 py-5">
            <h2 class="text-lg font-bold text-slate-900">Appointment History</h2>
            <p class="mt-1 text-sm text-slate-500">All your appointment requests and scheduled visits.</p>
        </div>

        @if ($appointments->count())
            <div class="overflow-x-auto">
                <table class="w-full min-w-[750px] text-left">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-6 py-4 font-semibold">Date & Time</th>
                            <th class="px-6 py-4 font-semibold">Doctor</th>
                            <th class="px-6 py-4 font-semibold">Service</th>
                            <th class="px-6 py-4 font-semibold">Status</th>
                            <th class="px-6 py-4 text-right font-semibold">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($appointments as $a)
                            @php
                                $statusClasses = [
                                    'pending' => 'bg-amber-50 text-amber-700 ring-amber-200',
                                    'approved' => 'bg-green-50 text-green-700 ring-green-200',
                                    'rejected' => 'bg-red-50 text-red-700 ring-red-200',
                                    'cancelled' => 'bg-slate-100 text-slate-600 ring-slate-200',
                                    'completed' => 'bg-blue-50 text-blue-700 ring-blue-200',
                                ];
                            @endphp
                            <tr class="transition hover:bg-slate-50">
                                <td class="px-6 py-5">
                                    <p class="font-semibold text-slate-900">
                                        {{ $a->appointment_date->format('M d, Y') }}
                                    </p>
                                    <p class="mt-1 text-sm text-slate-500">
                                        {{ \Carbon\Carbon::parse($a->appointment_time)->format('h:i A') }}
                                    </p>
                                </td>
                                <td class="px-6 py-5">
                                    <p class="font-semibold text-slate-800">{{ $a->doctor->user->name }}</p>
                                    <p class="mt-1 text-sm text-slate-500">{{ $a->doctor->specialization }}</p>
                                </td>
                                <td class="px-6 py-5 text-sm text-slate-700">
                                    {{ $a->service->service_name }}
                                </td>
                                <td class="px-6 py-5">
                                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold ring-1 ring-inset {{ $statusClasses[$a->status] ?? 'bg-slate-100 text-slate-600 ring-slate-200' }}">
                                        {{ ucfirst($a->status) }}
                                    </span>
                                    @if ($a->reason)
                                        <p class="mt-2 text-xs text-slate-500">Reason: {{ $a->reason }}</p>
                                    @endif
                                </td>
                                <td class="px-6 py-5 text-right">
                                    @if (in_array($a->status, ['pending', 'approved']))
                                        <form method="POST" action="{{ route('patient.appointments.cancel', $a) }}"
                                            onsubmit="return confirm('Cancel this appointment?')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                class="rounded-lg border border-red-200 px-3 py-2 text-sm font-semibold text-red-600 transition hover:bg-red-50">
                                                Cancel
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-sm text-slate-400">No action</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="px-6 py-16 text-center">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-blue-50 text-2xl text-blue-700">
                    +
                </div>
                <h3 class="mt-5 text-lg font-bold text-slate-900">No appointments yet</h3>
                <p class="mt-2 text-sm text-slate-500">Your appointment history will appear here once you book a visit.</p>
                <a href="{{ route('patient.appointments.create') }}"
                    class="mt-6 inline-flex rounded-xl bg-blue-700 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-800">
                    Book your first appointment
                </a>
            </div>
        @endif
    </div>

    <div class="mt-6">
        {{ $appointments->links() }}
    </div>
</div>
@endsection