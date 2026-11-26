<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\DoctorApplication;
use App\Models\User;
use App\Services\DoctorApplicationNotifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class DoctorApplicationController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status', 'pending');

        $query = DoctorApplication::query()->latest();
        if (in_array($status, ['pending', 'approved', 'rejected'], true)) {
            $query->where('status', $status);
        }

        $applications = $query->paginate(15)->withQueryString();

        $totals = DoctorApplication::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
        $counts = [
            'pending' => $totals['pending'] ?? 0,
            'approved' => $totals['approved'] ?? 0,
            'rejected' => $totals['rejected'] ?? 0,
        ];

        return view('admin.applications.index', compact('applications', 'counts'));
    }

    public function show(DoctorApplication $application): View
    {
        $application->load('reviewer');
        $isPdf = strtolower(pathinfo($application->license_path, PATHINFO_EXTENSION)) === 'pdf';

        return view('admin.applications.show', compact('application', 'isPdf'));
    }

    // The license is on the private disk, so only this admin-only route can serve it
    public function license(DoctorApplication $application)
    {
        abort_unless(
            $application->license_path && Storage::disk('local')->exists($application->license_path),
            404
        );

        return Storage::disk('local')->response($application->license_path, null, [
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ], 'inline');
    }

    public function approve(DoctorApplication $application, DoctorApplicationNotifier $notifier): RedirectResponse
    {
        $error = null;

        DB::transaction(function () use ($application, &$error) {
            $locked = DoctorApplication::lockForUpdate()->find($application->id);

            if (! $locked || ! $locked->isPending()) {
                $error = 'This application was already reviewed.';

                return;
            }

            if (User::where('email', $locked->email)->exists()) {
                $error = 'An account with this email already exists.';

                return;
            }

            $user = User::create([
                'name' => $locked->name,
                'email' => $locked->email,
                // already hashed when the application was submitted
                'password' => $locked->getRawOriginal('password'),
                'role' => 'doctor',
            ]);

            Doctor::create([
                'user_id' => $user->id,
                'specialization' => $locked->specialization,
                'is_active' => true,
            ]);

            $locked->update([
                'status' => 'approved',
                'reviewed_by' => auth()->id(),
                'reviewed_at' => now(),
            ]);
        });

        if ($error) {
            return back()->withErrors(['application' => $error]);
        }

        $notifier->approved($application->refresh());

        return redirect()->route('admin.applications.index')
            ->with('success', 'Application approved. The doctor can now log in.');
    }

    public function reject(Request $request, DoctorApplication $application, DoctorApplicationNotifier $notifier): RedirectResponse
    {
        $data = $request->validate([
            'reason' => ['required', 'string', 'max:255'],
        ]);

        if (! $application->isPending()) {
            return back()->withErrors(['application' => 'This application was already reviewed.']);
        }

        $path = $application->license_path;

        $application->update([
            'status' => 'rejected',
            'rejection_reason' => $data['reason'],
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
            'license_path' => '',
        ]);

        if ($path) {
            Storage::disk('local')->delete($path);
        }

        $notifier->rejected($application);

        return redirect()->route('admin.applications.index')
            ->with('success', 'Application rejected and the license file deleted.');
    }
}