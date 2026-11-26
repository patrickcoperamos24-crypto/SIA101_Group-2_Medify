<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Concerns\ChangesPassword;
use App\Http\Controllers\Concerns\ManagesProfilePhoto;
use App\Http\Controllers\Controller;
use App\Models\Patient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    use ChangesPassword, ManagesProfilePhoto;

    public function edit(): View
    {
        $patient = $this->patient()->load('user');

        return view('patient.profile', compact('patient'));
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        $patient = $this->patient();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+\-\s()]{7,30}$/'],
            'address' => ['nullable', 'string', 'max:255'],
            'birth_date' => ['nullable', 'date', 'before:today', 'after:1900-01-01'],
            'sex' => ['nullable', Rule::in(['male', 'female', 'other'])],
        ], [
            'phone.regex' => 'Enter a valid phone number (digits, spaces, + or - only).',
            'birth_date.before' => 'The date of birth must be in the past.',
        ]);

        DB::transaction(function () use ($user, $patient, $data) {
            $user->update(['name' => $data['name'], 'email' => $data['email']]);
            $patient->update([
                'phone' => $data['phone'] ?? null,
                'address' => $data['address'] ?? null,
                'birth_date' => $data['birth_date'] ?? null,
                'sex' => $data['sex'] ?? null,
            ]);
        });

        return back()->with('success', 'Profile updated.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        return $this->changePassword($request);
    }

    public function updatePhoto(Request $request): RedirectResponse
    {
        $this->replacePhoto($request, $this->patient(), 'patients');

        return back()->with('success', 'Profile photo updated.');
    }

    public function destroyPhoto(): RedirectResponse
    {
        $this->removePhoto($this->patient());

        return back()->with('success', 'Profile photo removed.');
    }

    private function patient(): Patient
    {
        return auth()->user()->patient ?? abort(403, 'Patient profile not found.');
    }
}