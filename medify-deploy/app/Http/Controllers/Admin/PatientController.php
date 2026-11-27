<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PatientController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('q');

        $patients = Patient::with('user')
            ->withCount('appointments')
            ->when($search, fn ($q) => $q->whereHas('user', fn ($u) => $u
                ->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")))
            ->paginate(10)
            ->withQueryString();

        return view('admin.patients.index', compact('patients', 'search'));
    }

    public function edit(Patient $patient): View
    {
        $patient->load('user');

        return view('admin.patients.edit', compact('patient'));
    }

    public function update(Request $request, Patient $patient): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($patient->user_id)],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:255'],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        $user = $patient->user;
        $user->name = $data['name'];
        $user->email = $data['email'];
        if (! empty($data['password'])) {
            $user->password = $data['password'];
        }
        $user->save();

        $patient->update(['phone' => $data['phone'] ?? null, 'address' => $data['address'] ?? null]);

        return redirect()->route('admin.patients.index')->with('success', 'Patient updated.');
    }

    public function destroy(Patient $patient): RedirectResponse
    {
        // Deleting the user also removes the patient profile and their appointments (cascade)
        $patient->user->delete();

        return back()->with('success', 'Patient account deleted.');
    }
}