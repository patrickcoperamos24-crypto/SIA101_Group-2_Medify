<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>My Appointments</title></head>
<body>
    <a href="{{ route('patient.dashboard') }}">Back</a>
    <h1>My Appointments</h1>

    @if (session('success')) <p>{{ session('success') }}</p> @endif
    @if ($errors->any())
        <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    @endif

    <table border="1" cellpadding="6">
        <tr><th>Date</th><th>Time</th><th>Doctor</th><th>Service</th><th>Status</th><th>Action</th></tr>
        @forelse ($appointments as $a)
            <tr>
                <td>{{ $a->appointment_date->format('M d, Y') }}</td>
                <td>{{ \Carbon\Carbon::parse($a->appointment_time)->format('h:i A') }}</td>
                <td>{{ $a->doctor->user->name }}</td>
                <td>{{ $a->service->service_name }}</td>
                <td>{{ ucfirst($a->status) }} @if ($a->reason) ({{ $a->reason }}) @endif</td>
                <td>
                    @if (in_array($a->status, ['pending', 'approved']))
                        <form method="POST" action="{{ route('patient.appointments.cancel', $a) }}">
                            @csrf @method('PATCH')
                            <button onclick="return confirm('Cancel this appointment?')">Cancel</button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="6">No appointments yet.</td></tr>
        @endforelse
    </table>

    {{ $appointments->links() }}
</body>
</html>