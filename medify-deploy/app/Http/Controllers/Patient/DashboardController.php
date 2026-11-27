<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $patient = auth()->user()->patient ?? abort(403, 'Patient profile not found.');

        $upcoming = $patient->appointments()
            ->with(['doctor.user', 'service'])
            ->whereIn('status', ['pending', 'approved'])
            ->whereDate('appointment_date', '>=', today())
            ->orderBy('appointment_date')
            ->orderBy('appointment_time')
            ->take(5)
            ->get();

        $counts = [
            'pending' => $patient->appointments()->where('status', 'pending')->count(),
            'approved' => $patient->appointments()->where('status', 'approved')->count(),
            'total' => $patient->appointments()->count(),
        ];

        $doctors = Doctor::with(['user', 'schedules'])
            ->where('is_active', true)
            ->get();

        // Dates shown as markers on the calendar widget
        $calendar = $patient->appointments()
            ->with('doctor.user')
            ->whereIn('status', ['pending', 'approved'])
            ->get()
            ->map(fn ($a) => [
                'date' => $a->appointment_date->format('Y-m-d'),
                'time' => Carbon::parse($a->appointment_time)->format('h:i A'),
                'doctor' => $a->doctor->user->name,
                'status' => ucfirst($a->status),
            ])
            ->values();

        return view('patient.dashboard', compact('upcoming', 'counts', 'doctors', 'calendar'));
    }
}