@extends('layouts.doctor')
@section('title', 'My schedule')
@section('content')
    <h1>My Schedule</h1>
    <p>Set the days and hours patients can book you. Appointments are booked in 30-minute slots.</p>

    <form method="POST" action="{{ route('doctor.schedule.store') }}">
        @csrf
        <select name="available_day" required>
            @foreach ($days as $day)
                <option value="{{ $day }}" @selected(old('available_day') === $day)>{{ $day }}</option>
            @endforeach
        </select>
        <input type="time" name="start_time" value="{{ old('start_time') }}" required>
        <span class="text-slate-500">to</span>
        <input type="time" name="end_time" value="{{ old('end_time') }}" required>
        <button>Add availability</button>
    </form>

    <table>
        <tr><th>Day</th><th>From</th><th>To</th><th>Action</th></tr>
        @forelse ($schedules as $s)
            <tr>
                <td class="font-semibold text-slate-900">{{ $s->available_day }}</td>
                <td>{{ substr($s->start_time, 0, 5) }}</td>
                <td>{{ substr($s->end_time, 0, 5) }}</td>
                <td>
                    <form method="POST" action="{{ route('doctor.schedule.destroy', $s) }}">
                        @csrf @method('DELETE')
                        <button onclick="return confirm('Remove this schedule?')">Remove</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="4">No schedule yet.</td></tr>
        @endforelse
    </table>
@endsection