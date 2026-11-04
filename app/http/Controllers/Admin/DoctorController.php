<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class DoctorController extends Controller
{
    public function index(): View
    {
        $doctors = Doctor::with(['user', 'schedules'])
            ->where('is_active', true)
            ->get();

        return view('admin.doctors', compact('doctors'));
    }
}