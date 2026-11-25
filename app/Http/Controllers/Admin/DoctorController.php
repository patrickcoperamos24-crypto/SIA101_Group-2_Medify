<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DoctorController extends Controller
{
    public function index(): View
    {
        $doctors = Doctor::with('user')->withCount('schedules')->get();

        return view('admin.doctors.index', compact('doctors'));
    }

    public function create(): View
    {
        return view('admin.doctors.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'specialization' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => 'doctor',
            ]);

            Doctor::create([
                'user_id' => $user->id,
                'specialization' => $data['specialization'],
                'is_active' => true,
            ]);
        });

        return redirect()->route('admin.doctors.index')->with('success', 'Doctor added.');
    }

    public function edit(Doctor $doctor): View
    {
        $doctor->load('user');

        return view('admin.doctors.edit', compact('doctor'));
    }

    public function update(Request $request, Doctor $doctor): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($doctor->user_id)],
            'specialization' => ['required', 'string', 'max:255'],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

                // Deactivating is blocked while the doctor still has open future appointments
        if ($doctor->is_active && ! $request->boolean('is_active')) {
            $open = $doctor->appointments()
                ->whereIn('status', ['pending', 'approved'])
                ->whereDate('appointment_date', '>=', now()->toDateString())
                ->count();

            if ($open > 0) {
                return back()->withInput()->withErrors([
                    'is_active' => "This doctor still has {$open} pending or approved appointment(s). Cancel or complete them before deactivating.",
                ]);
            }
        }

        $user = $doctor->user;
        $user->name = $data['name'];
        $user->email = $data['email'];
        if (! empty($data['password'])) {
            $user->password = $data['password'];
        }
        $user->save();

        $doctor->update([
            'specialization' => $data['specialization'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.doctors.index')->with('success', 'Doctor updated.');
    }
}