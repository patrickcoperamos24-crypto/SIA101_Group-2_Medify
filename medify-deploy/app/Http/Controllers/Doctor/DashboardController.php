<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $doctor = auth()->user()->doctor ?? abort(403, 'Doctor profile not found.');

        $today = $doctor->appointments()
            ->with(['patient.user', 'service'])
            ->whereDate('appointment_date', today())
            ->whereIn('status', ['pending', 'approved'])
            ->orderBy('appointment_time')
            ->get();

        $counts = [
            'today' => $today->count(),
            'pending' => $doctor->appointments()->where('status', 'pending')->count(),
            'upcoming' => $doctor->appointments()->where('status', 'approved')
                ->whereDate('appointment_date', '>=', today())->count(),
            'completed' => $doctor->appointments()->where('status', 'completed')->count(),
        ];

        return view('doctor.dashboard', compact('today', 'counts'));
    }
}