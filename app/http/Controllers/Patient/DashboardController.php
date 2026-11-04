<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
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

        return view('patient.dashboard', compact('upcoming', 'counts'));
    }
}