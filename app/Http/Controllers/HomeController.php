<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function index()
    {
        if (auth()->check()) {
            $area = match (auth()->user()->role) {
                'admin'  => 'admin.dashboard',
                'doctor' => 'doctor.dashboard',
                default  => 'patient.dashboard',
            };

            return redirect()->route($area);
        }

        return view('welcome');
    }
}