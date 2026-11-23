<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Services\AppointmentNotifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AppointmentController extends Controller
{
    private const STATUSES = ['pending', 'approved', 'rejected', 'cancelled', 'completed'];

    public function index(Request $request): View
    {
        $status = $request->query('status');

        $appointments = $this->doctor()->appointments()
            ->with(['patient.user', 'service'])
            ->when(in_array($status, self::STATUSES, true), fn ($q) => $q->where('status', $status))
            ->orderByDesc('appointment_date')
            ->orderByDesc('appointment_time')
            ->paginate(10)
            ->withQueryString();

        return view('doctor.appointments', compact('appointments', 'status'));
    }

    public function approve(Appointment $appointment): RedirectResponse
    {
        $this->authorizeOwn($appointment);

        // Atomic: the row only changes if it is STILL pending at write time
        $updated = Appointment::whereKey($appointment->id)
            ->where('status', 'pending')
            ->update(['status' => 'approved']);

        if ($updated === 0) {
            return back()->withErrors(['appointment' => 'Only pending requests can be approved.']);
        }

        app(AppointmentNotifier::class)->approved($appointment->refresh());

        return back()->with('success', 'Appointment approved.');
    }

    public function reject(Request $request, Appointment $appointment): RedirectResponse
    {
        $this->authorizeOwn($appointment);

        $data = $request->validate(['reason' => ['required', 'string', 'max:255']]);

        $updated = Appointment::whereKey($appointment->id)
            ->where('status', 'pending')
            ->update([
                'status' => 'rejected',
                'reason' => $data['reason'],
                'slot_lock' => null,   // frees the slot for other patients
            ]);

        if ($updated === 0) {
            return back()->withErrors(['appointment' => 'Only pending requests can be rejected.']);
        }

        app(AppointmentNotifier::class)->rejected($appointment->refresh());

        return back()->with('success', 'Appointment rejected.');
    }

    public function complete(Appointment $appointment): RedirectResponse
    {
        $this->authorizeOwn($appointment);

        $updated = Appointment::whereKey($appointment->id)
            ->where('status', 'approved')
            ->update(['status' => 'completed', 'slot_lock' => null]);

        if ($updated === 0) {
            return back()->withErrors(['appointment' => 'Only approved appointments can be completed.']);
        }

        return back()->with('success', 'Appointment marked as completed.');
    }

    private function doctor(): Doctor
    {
        return auth()->user()->doctor ?? abort(403, 'Doctor profile not found.');
    }

    // A doctor can only act on their own appointments
    private function authorizeOwn(Appointment $appointment): void
    {
        abort_unless($appointment->doctor_id === $this->doctor()->id, 403);
    }
}