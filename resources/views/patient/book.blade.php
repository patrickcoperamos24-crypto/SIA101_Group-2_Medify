<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>Book Appointment</title></head>
<body>
    <a href="{{ route('patient.dashboard') }}">Back</a>
    <h1>Book an Appointment</h1>

    @if ($errors->any())
        <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    @endif

    {{-- Step 1: choose doctor and date --}}
    <form method="GET" action="{{ route('patient.appointments.create') }}">
        <select name="doctor_id" required>
            <option value="">Select doctor</option>
            @foreach ($doctors as $d)
                <option value="{{ $d->id }}" @selected(request('doctor_id') == $d->id)>
                    {{ $d->user->name }} ({{ $d->specialization }})
                </option>
            @endforeach
        </select>
        <input type="date" name="appointment_date" value="{{ request('appointment_date') }}" min="{{ today()->toDateString() }}" required>
        <button>Check available times</button>
    </form>

    {{-- Step 2: choose time and service --}}
    @if ($slots !== null)
        @if (count($slots) === 0)
            <p>No available slots for that doctor on that date. Try another date.</p>
        @else
            <form method="POST" action="{{ route('patient.appointments.store') }}">
                @csrf
                <input type="hidden" name="doctor_id" value="{{ $selectedDoctor->id }}">
                <input type="hidden" name="appointment_date" value="{{ request('appointment_date') }}">

                <select name="appointment_time" required>
                    @foreach ($slots as $time)
                        <option value="{{ $time }}">{{ \Carbon\Carbon::parse($time)->format('h:i A') }}</option>
                    @endforeach
                </select>

                <select name="service_id" required>
                    <option value="">Select service</option>
                    @foreach ($services as $s)
                        <option value="{{ $s->id }}">{{ $s->service_name }}</option>
                    @endforeach
                </select>

                <textarea name="notes" placeholder="Notes (optional)">{{ old('notes') }}</textarea>
                <button>Request appointment</button>
            </form>
        @endif
    @endif
</body>
</html>