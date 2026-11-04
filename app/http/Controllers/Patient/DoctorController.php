<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use Illuminate\View\View;

class DoctorController extends Controller
{
    public function index(): View
    {
        $doctors = Doctor::with(['user', 'schedules'])
            ->where('is_active', true)
            ->get();

        return view('patient.doctors', compact('doctors'));
    }
}