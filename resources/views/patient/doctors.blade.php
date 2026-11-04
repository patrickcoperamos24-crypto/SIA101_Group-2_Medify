<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>Doctors</title></head>
<body>
    <a href="{{ route('patient.dashboard') }}">Back</a>
    <h1>Our Doctors</h1>
    @foreach ($doctors as $doctor)
        <div>
            <h3>{{ $doctor->user->name }}: {{ $doctor->specialization }}</h3>
            <ul>
                @foreach ($doctor->schedules as $s)
                    <li>{{ $s->available_day }}: {{ substr($s->start_time, 0, 5) }} to {{ substr($s->end_time, 0, 5) }}</li>
                @endforeach
            </ul>
            <a href="{{ route('patient.appointments.create', ['doctor_id' => $doctor->id]) }}">Book</a>
        </div>
    @endforeach
</body>
</html>