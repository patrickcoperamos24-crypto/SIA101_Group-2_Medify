@extends('layouts.doctor')
@section('title', 'My patients')
@section('content')
    <h1>My Patients</h1>
    <p>Patients who have booked an appointment with you. Only you and the clinic admin can see this list.</p>

    <form method="GET" action="{{ route('doctor.patients.index') }}">
        <input name="q" value="{{ $search }}" placeholder="Search name or email" class="w-full max-w-xs">
        <button>Search</button>
    </form>

    <table>
        <tr><th>Patient</th><th>Contact</th><th>Visits</th><th>Last appointment</th><th>Action</th></tr>
        @forelse ($patients as $p)
            <tr>
                <td>
                    <a href="{{ route('doctor.patients.show', $p) }}" class="flex items-center gap-3 hover:no-underline">
                        <x-patient-photo :patient="$p" size="size-10" />
                        <span class="font-semibold text-slate-900">{{ $p->user->name }}</span>
                    </a>
                </td>
                <td>
                    {{ $p->user->email }}
                    <div class="text-xs text-slate-500">{{ $p->phone }}</div>
                </td>
                <td>{{ $p->visits_count }}</td>
                <td>{{ \Carbon\Carbon::parse($p->last_visit)->format('M d, Y') }}</td>
                <td><a href="{{ route('doctor.patients.show', $p) }}">View profile</a></td>
            </tr>
        @empty
            <tr><td colspan="5">No patients found.</td></tr>
        @endforelse
    </table>

    {{ $patients->links() }}
@endsection