@extends('layouts.admin')
@section('title', 'Appointments')
@section('content')
    <h1>Appointment Records</h1>

    <form method="GET" action="{{ route('admin.appointments.index') }}">
        <select name="status">
            <option value="">All statuses</option>
            @foreach (['pending', 'approved', 'rejected', 'cancelled', 'completed'] as $s)
                <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
        <select name="doctor_id">
            <option value="">All doctors</option>
            @foreach ($doctors as $d)
                <option value="{{ $d->id }}" @selected(request('doctor_id') == $d->id)>{{ $d->user->name }}</option>
            @endforeach
        </select>
        <input type="date" name="date" value="{{ request('date') }}">
        <button>Filter</button>
        <a href="{{ route('admin.appointments.index') }}">Reset</a>
    </form>

    <table border="1" cellpadding="6">
        <tr><th>Date</th><th>Time</th><th>Patient</th><th>Doctor</th><th>Service</th><th>Status</th><th>Action</th></tr>
        @forelse ($appointments as $a)
            <tr>
                <td>{{ $a->appointment_date->format('M d, Y') }}</td>
                <td>{{ \Carbon\Carbon::parse($a->appointment_time)->format('h:i A') }}</td>
                <td>{{ $a->patient->user->name }}</td>
                <td>{{ $a->doctor->user->name }}</td>
                <td>{{ $a->service->service_name }}</td>
                <td>{{ ucfirst($a->status) }} @if ($a->reason) ({{ $a->reason }}) @endif</td>
                <td>
                    @if (in_array($a->status, ['pending', 'approved']))
                        <form method="POST" action="{{ route('admin.appointments.cancel', $a) }}">
                            @csrf @method('PATCH')
                            <input name="reason" placeholder="Reason (optional)">
                            <button onclick="return confirm('Cancel this appointment?')">Cancel</button>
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