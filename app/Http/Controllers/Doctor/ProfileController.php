<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(): View
    {
        $doctor = auth()->user()->doctor ?? abort(403, 'Doctor profile not found.');

        return view('doctor.profile', compact('doctor'));
    }

    public function updatePhoto(Request $request): RedirectResponse
    {
        $doctor = auth()->user()->doctor ?? abort(403, 'Doctor profile not found.');

        $request->validate([
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048', 'dimensions:min_width=200,min_height=200'],
        ], [
            'photo.max' => 'The photo must be 2 MB or smaller.',
            'photo.dimensions' => 'The photo must be at least 200 x 200 pixels.',
        ]);

        $newPath = $request->file('photo')->store('doctors', 'public');

        if ($doctor->photo_path) {
            Storage::disk('public')->delete($doctor->photo_path);
        }

        $doctor->update(['photo_path' => $newPath]);

        return back()->with('success', 'Profile photo updated.');
    }

    public function destroyPhoto(): RedirectResponse
    {
        $doctor = auth()->user()->doctor ?? abort(403, 'Doctor profile not found.');

        if ($doctor->photo_path) {
            Storage::disk('public')->delete($doctor->photo_path);
            $doctor->update(['photo_path' => null]);
        }

        return back()->with('success', 'Profile photo removed.');
    }
}