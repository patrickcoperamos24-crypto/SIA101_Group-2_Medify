@extends('layouts.doctor')
@section('title', 'Appointments')
@section('content')
    <h1>Appointments</h1>
    <p>
        Filter:
        <a href="{{ route('doctor.appointments.index') }}">All</a>
        @foreach (['pending', 'approved', 'rejected', 'cancelled', 'completed'] as $s)
            | <a href="{{ route('doctor.appointments.index', ['status' => $s]) }}">{{ ucfirst($s) }}</a>
        @endforeach
    </p>

    <table border="1" cellpadding="6">
        <tr><th>Date</th><th>Time</th><th>Patient</th><th>Service</th><th>Notes</th><th>Status</th><th>Actions</th></tr>
        @forelse ($appointments as $a)
            <tr>
                <td>{{ $a->appointment_date->format('M d, Y') }}</td>
                <td>{{ \Carbon\Carbon::parse($a->appointment_time)->format('h:i A') }}</td>
                <td>{{ $a->patient->user->name }}</td>
                <td>{{ $a->service->service_name }}</td>
                <td>{{ $a->notes }}</td>
                <td>{{ ucfirst($a->status) }} @if ($a->reason) ({{ $a->reason }}) @endif</td>
                <td>
                    @if ($a->status === 'pending')
                        <form method="POST" action="{{ route('doctor.appointments.approve', $a) }}" style="display:inline">
                            @csrf @method('PATCH') <button>Approve</button>
                        </form>
                        <form method="POST" action="{{ route('doctor.appointments.reject', $a) }}" style="display:inline">
                            @csrf @method('PATCH')
                            <input name="reason" placeholder="Reason" required>
                            <button>Reject</button>
                        </form>
                    @elseif ($a->status === 'approved')
                        <form method="POST" action="{{ route('doctor.appointments.complete', $a) }}" style="display:inline">
                            @csrf @method('PATCH') <button>Mark completed</button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="7">No appointments found.</td></tr>
        @endforelse
    </table>

    {{ $appointments->links() }}
@endsection