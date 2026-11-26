<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Services\AppointmentNotifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AppointmentController extends Controller
{
    public function index(Request $request): View
    {
        $appointments = Appointment::with(['patient.user', 'doctor.user', 'service'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('date'), fn ($q) => $q->whereDate('appointment_date', $request->date))
            ->when($request->filled('doctor_id'), fn ($q) => $q->where('doctor_id', $request->doctor_id))
            ->orderByDesc('appointment_date')
            ->orderByDesc('appointment_time')
            ->paginate(15)
            ->withQueryString();

        $doctors = Doctor::with('user')->get();

        return view('admin.appointments.index', compact('appointments', 'doctors'));
    }

    public function cancel(Request $request, Appointment $appointment): RedirectResponse
    {
        $data = $request->validate(['reason' => ['nullable', 'string', 'max:255']]);

        if (! in_array($appointment->status, ['pending', 'approved'], true)) {
            return back()->withErrors(['appointment' => 'This appointment can no longer be cancelled.']);
        }

        $appointment->update([
            'status' => 'cancelled',
            'reason' => $data['reason'] ?? 'Cancelled by admin',
            'slot_lock' => null,
        ]);

        app(AppointmentNotifier::class)->cancelled($appointment, 'admin');

        return back()->with('success', 'Appointment cancelled.');
    }
}