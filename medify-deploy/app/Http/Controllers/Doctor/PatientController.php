<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PatientController extends Controller
{
    public function index(Request $request): View
    {
        $doctor = $this->doctor();
        $search = trim((string) $request->query('q', ''));

        $patients = Patient::query()
            ->whereHas('appointments', fn ($q) => $q->where('doctor_id', $doctor->id))
            ->with('user')
            ->withCount(['appointments as visits_count' => fn ($q) => $q->where('doctor_id', $doctor->id)])
            ->withMax(['appointments as last_visit' => fn ($q) => $q->where('doctor_id', $doctor->id)], 'appointment_date')
            ->when($search !== '', fn ($q) => $q->whereHas('user', fn ($u) => $u->where(
                fn ($w) => $w->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%")
            )))
            ->orderByDesc('last_visit')
            ->paginate(15)
            ->withQueryString();

        return view('doctor.patients.index', compact('patients', 'search'));
    }

    public function show(Patient $patient): View
    {
        $doctor = $this->doctor();

        // A doctor may only open patients who have an appointment with them
        abort_unless($patient->appointments()->where('doctor_id', $doctor->id)->exists(), 404);

        $patient->load('user');

        $appointments = $patient->appointments()
            ->where('doctor_id', $doctor->id)
            ->with('service')
            ->orderByDesc('appointment_date')
            ->orderByDesc('appointment_time')
            ->get();

        $summary = [
            'completed' => $appointments->where('status', 'completed')->count(),
            'upcoming' => $appointments->whereIn('status', ['pending', 'approved'])
                ->filter(fn ($a) => $a->appointment_date->gte(today()))->count(),
            'total' => $appointments->count(),
        ];

        return view('doctor.patients.show', compact('patient', 'appointments', 'summary'));
    }

    private function doctor(): Doctor
    {
        return auth()->user()->doctor ?? abort(403, 'Doctor profile not found.');
    }
}