<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\DoctorApplication;
use App\Services\DoctorApplicationNotifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DoctorApplicationController extends Controller
{
    public function create(): View
    {
        return view('auth.doctor-apply');
    }

    public function store(Request $request, DoctorApplicationNotifier $notifier): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required', 'email', 'max:255',
                'unique:users,email',
                Rule::unique('doctor_applications', 'email')->where('status', 'pending'),
            ],
            'specialization' => ['required', 'string', 'max:255'],
            'license_number' => [
                'required', 'string', 'max:50',
                Rule::unique('doctor_applications', 'license_number')->whereIn('status', ['pending', 'approved']),
            ],
            'license' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:4096'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'consent' => ['accepted'],
        ], [
            'email.unique' => 'This email already has an account or a pending application.',
            'license_number.unique' => 'This license number has already been submitted.',
            'license.max' => 'The license file must be 4 MB or smaller.',
            'license.mimes' => 'The license must be a JPG, PNG or PDF file.',
            'consent.accepted' => 'You must agree to the license verification notice.',
        ]);

        // Private disk (storage/app/private): not reachable from the browser
        $path = $request->file('license')->store('license-proofs', 'local');

        try {
            $application = DoctorApplication::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'specialization' => $data['specialization'],
                'license_number' => $data['license_number'],
                'license_path' => $path,
                'password' => $data['password'],
            ]);
        } catch (\Throwable $e) {
            Storage::disk('local')->delete($path);
            throw $e;
        }

        $notifier->received($application);

        return redirect()->route('doctor-application.received')
            ->with('applied_email', $application->email);
    }

    public function received(): View
    {
        return view('auth.doctor-apply-received');
    }
}