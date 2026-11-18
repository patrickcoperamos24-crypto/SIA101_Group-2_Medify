@extends('layouts.doctor')
@section('title', 'Appointments')
@section('content')
    <h1>Appointments</h1>
    <p>Review requests, approve or reject them, and mark finished visits as completed.</p>

    @php $current = request('status'); @endphp
    <div class="my-5 flex flex-wrap gap-2">
        <a href="{{ route('doctor.appointments.index') }}"
            @class([
                'rounded-full px-4 py-1.5 text-sm font-semibold ring-1 ring-inset hover:no-underline',
                'bg-blue-700 text-white ring-blue-700' => ! $current,
                'bg-white text-slate-600 ring-slate-300 hover:bg-slate-50' => $current,
            ])>All</a>
        @foreach (['pending', 'approved', 'rejected', 'cancelled', 'completed'] as $s)
            <a href="{{ route('doctor.appointments.index', ['status' => $s]) }}"
                @class([
                    'rounded-full px-4 py-1.5 text-sm font-semibold ring-1 ring-inset hover:no-underline',
                    'bg-blue-700 text-white ring-blue-700' => $current === $s,
                    'bg-white text-slate-600 ring-slate-300 hover:bg-slate-50' => $current !== $s,
                ])>{{ ucfirst($s) }}</a>
        @endforeach
    </div>

    <table>
        <tr><th>Date</th><th>Time</th><th>Patient</th><th>Service</th><th>Notes</th><th>Status</th><th>Actions</th></tr>
        @forelse ($appointments as $a)
            <tr>
                <td>{{ $a->appointment_date->format('M d, Y') }}</td>
                <td>{{ \Carbon\Carbon::parse($a->appointment_time)->format('h:i A') }}</td>
                <td>
                    <a href="{{ route('doctor.patients.show', $a->patient) }}" class="flex items-center gap-2 hover:no-underline">
                        <x-patient-photo :patient="$a->patient" size="size-8" />
                        <span class="font-semibold text-slate-900">{{ $a->patient->user->name }}</span>
                    </a>
                </td>
                <td>{{ $a->service->service_name }}</td>
                <td>{{ $a->notes }}</td>
                <td>
                    <x-status-badge :status="$a->status" />
                    @if ($a->reason)
                        <div class="mt-1 text-xs text-slate-500">{{ $a->reason }}</div>
                    @endif
                </td>
                <td>
                    @if ($a->status === 'pending')
                        <form method="POST" action="{{ route('doctor.appointments.approve', $a) }}">
                            @csrf @method('PATCH') <button>Approve</button>
                        </form>
                        <form method="POST" action="{{ route('doctor.appointments.reject', $a) }}">
                            @csrf @method('PATCH')
                            <input name="reason" placeholder="Reason" required>
                            <button>Reject</button>
                        </form>
                    @elseif ($a->status === 'approved')
                        <form method="POST" action="{{ route('doctor.appointments.complete', $a) }}">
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