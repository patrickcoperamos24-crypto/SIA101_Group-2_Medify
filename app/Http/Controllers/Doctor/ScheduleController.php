<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Schedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    private const DAYS = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];

    public function index(): View
    {
        $dayOrder = [
            'Monday',
            'Tuesday',
            'Wednesday',
            'Thursday',
            'Friday',
            'Saturday',
            'Sunday',
        ];

        $schedules = $this->doctor()->schedules()
            ->orderBy('start_time')
            ->get()
            ->sortBy(function ($schedule) use ($dayOrder) {
                return array_search($schedule->available_day, $dayOrder);
            })
            ->values();

        return view('doctor.schedule', [
            'schedules' => $schedules,
            'days' => self::DAYS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'available_day' => ['required', Rule::in(self::DAYS)],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
        ]);

        $doctor = $this->doctor();

        $overlaps = $doctor->schedules()
            ->where('available_day', $data['available_day'])
            ->where('start_time', '<', $data['end_time'].':00')
            ->where('end_time', '>', $data['start_time'].':00')
            ->exists();

        if ($overlaps) {
            return back()->withInput()->withErrors([
                'start_time' => 'This time overlaps with an existing schedule on that day.',
            ]);
        }

        $doctor->schedules()->create($data);

        return back()->with('success', 'Schedule added.');
    }

    public function destroy(Schedule $schedule): RedirectResponse
    {
        abort_unless($schedule->doctor_id === $this->doctor()->id, 403);

        $schedule->delete();

        return back()->with('success', 'Schedule removed.');
    }

    private function doctor(): Doctor
    {
        return auth()->user()->doctor ?? abort(403, 'Doctor profile not found.');
    }
}