<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Concerns\ChangesPassword;
use App\Http\Controllers\Concerns\ManagesProfilePhoto;
use App\Http\Controllers\Controller;
use App\Models\Doctor;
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
        $doctor = $this->doctor()->load('user');

        return view('doctor.profile', compact('doctor'));
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        $doctor = $this->doctor();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+\-\s()]{7,30}$/'],
            'bio' => ['nullable', 'string', 'max:500'],
        ], [
            'phone.regex' => 'Enter a valid phone number (digits, spaces, + or - only).',
        ]);

        // Specialization is deliberately not editable here: it was verified during the application
        DB::transaction(function () use ($user, $doctor, $data) {
            $user->update(['name' => $data['name'], 'email' => $data['email']]);
            $doctor->update([
                'phone' => $data['phone'] ?? null,
                'bio' => $data['bio'] ?? null,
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
        $this->replacePhoto($request, $this->doctor(), 'doctors');

        return back()->with('success', 'Profile photo updated.');
    }

    public function destroyPhoto(): RedirectResponse
    {
        $this->removePhoto($this->doctor());

        return back()->with('success', 'Profile photo removed.');
    }

    private function doctor(): Doctor
    {
        return auth()->user()->doctor ?? abort(403, 'Doctor profile not found.');
    }
}