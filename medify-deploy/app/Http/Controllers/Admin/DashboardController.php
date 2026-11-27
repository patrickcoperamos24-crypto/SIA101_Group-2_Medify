<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\DoctorApplication;
use App\Models\Patient;
use App\Models\Service;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'patients' => Patient::count(),
            'doctors' => Doctor::where('is_active', true)->count(),
            'services' => Service::where('is_active', true)->count(),
            'total' => Appointment::count(),
            'pending' => Appointment::where('status', 'pending')->count(),
            'approved' => Appointment::where('status', 'approved')->count(),
            'today' => Appointment::whereDate('appointment_date', today())
                ->whereIn('status', ['pending', 'approved'])->count(),
            'applications' => DoctorApplication::pending()->count(),
        ];

        $recent = Appointment::with(['patient.user', 'doctor.user', 'service'])
            ->latest()
            ->take(8)
            ->get();

        return view('admin.dashboard', compact('stats', 'recent'));
    }
}