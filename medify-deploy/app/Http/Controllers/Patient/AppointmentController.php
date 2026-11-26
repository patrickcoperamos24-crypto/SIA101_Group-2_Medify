<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Service;
use App\Services\AppointmentNotifier;
use Carbon\Carbon;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AppointmentController extends Controller
{

    private const MAX_ACTIVE_BOOKINGS = 3;
    private const BOOKING_HORIZON_DAYS = 60;

    public function index(): View
    {
        $appointments = $this->patient()->appointments()
            ->with(['doctor.user', 'service'])
            ->orderByDesc('appointment_date')
            ->orderByDesc('appointment_time')
            ->paginate(10);

        return view('patient.appointments', compact('appointments'));
    }

    public function create(Request $request): View
    {
        $doctors = Doctor::with('user')->where('is_active', true)->get();
        $services = Service::where('is_active', true)->get();

        $slots = null;
        $selectedDoctor = null;

        if ($request->filled('doctor_id') && $request->filled('appointment_date')) {
            $request->validate([
                'doctor_id' => ['exists:doctors,id'],
                'appointment_date' => ['date', 'after_or_equal:today'],
            ]);

            $selectedDoctor = $doctors->firstWhere('id', (int) $request->doctor_id);
            $slots = $selectedDoctor
                ? $selectedDoctor->availableSlots($request->appointment_date)
                : [];
        }

        return view('patient.book', compact('doctors', 'services', 'slots', 'selectedDoctor'));
    }

    // JSON endpoint, so the frontend can load slots with JavaScript if they want
    public function slots(Request $request): JsonResponse
    {
        $data = $request->validate([
            'doctor_id' => ['required', 'exists:doctors,id'],
            'appointment_date' => ['required', 'date', 'after_or_equal:today'],
        ]);

        $doctor = Doctor::where('is_active', true)->findOrFail($data['doctor_id']);

        return response()->json([
            'slots' => $doctor->availableSlots($data['appointment_date']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $horizon = now()->addDays(self::BOOKING_HORIZON_DAYS)->toDateString();

        $data = $request->validate([
            'doctor_id' => ['required', 'exists:doctors,id'],
            'service_id' => ['required', 'exists:services,id'],
            'appointment_date' => ['required', 'date', 'after_or_equal:today', "before_or_equal:{$horizon}"],
            'appointment_time' => ['required', 'date_format:H:i'],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'appointment_date.before_or_equal' => 'Appointments can only be booked up to 60 days ahead.',
        ]);

        $doctor = Doctor::where('is_active', true)->findOrFail($data['doctor_id']);
        Service::where('is_active', true)->findOrFail($data['service_id']);

        $date = Carbon::parse($data['appointment_date'])->toDateString();
        $patient = $this->patient();

        // Limit 1: a patient cannot hold more than MAX_ACTIVE_BOOKINGS open appointments
        $active = $patient->appointments()
            ->whereIn('status', ['pending', 'approved'])
            ->whereDate('appointment_date', '>=', now()->toDateString())
            ->count();

        if ($active >= self::MAX_ACTIVE_BOOKINGS) {
            return back()->withInput()->withErrors([
                'appointment_time' => 'You already have 3 active appointments. Cancel one or wait until it is completed before booking another.',
            ]);
        }

        // Limit 2: a patient cannot be in two places at the same date and time
        $clash = $patient->appointments()
            ->whereIn('status', ['pending', 'approved'])
            ->whereDate('appointment_date', $date)
            ->where('appointment_time', $data['appointment_time'])
            ->exists();

        if ($clash) {
            return back()->withInput()->withErrors([
                'appointment_time' => 'You already have an appointment at that date and time.',
            ]);
        }

        // The chosen time must be one of the doctor's free slots
        if (! in_array($data['appointment_time'], $doctor->availableSlots($date), true)) {
            return back()->withInput()->withErrors([
                'appointment_time' => 'That time is not available. Please choose another slot.',
            ]);
        }

        try {
            $appointment = Appointment::create([
                'patient_id' => $patient->id,
                'doctor_id' => $doctor->id,
                'service_id' => $data['service_id'],
                'appointment_date' => $date,
                'appointment_time' => $data['appointment_time'],
                'status' => 'pending',
                'notes' => $data['notes'] ?? null,
                // The unique index on slot_lock is the database-level double-booking guard
                'slot_lock' => $doctor->id.'-'.$date.'-'.$data['appointment_time'],
            ]);
        } catch (UniqueConstraintViolationException) {
            return back()->withInput()->withErrors([
                'appointment_time' => 'Sorry, someone just booked that slot. Please pick another time.',
            ]);
        }

        app(AppointmentNotifier::class)->received($appointment);

        return redirect()->route('patient.appointments.index')
            ->with('success', 'Appointment requested. Please wait for the doctor to approve it.');
    }
    
    public function cancel(Request $request, Appointment $appointment): RedirectResponse
    {
        abort_unless($appointment->patient_id === $this->patient()->id, 403);

        $data = $request->validate(['reason' => ['nullable', 'string', 'max:255']]);

        // Atomic: only flips the row if it is STILL pending/approved at write time
        $updated = Appointment::whereKey($appointment->id)
            ->whereIn('status', ['pending', 'approved'])
            ->update([
                'status' => 'cancelled',
                'reason' => $data['reason'] ?? null,
                'slot_lock' => null,   // frees the slot for other patients
            ]);

        if ($updated === 0) {
            return back()->withErrors(['appointment' => 'This appointment can no longer be cancelled.']);
        }

        app(AppointmentNotifier::class)->cancelled($appointment->refresh(), 'patient');

        return back()->with('success', 'Appointment cancelled.');
    }
    private function patient(): Patient
    {
        return auth()->user()->patient ?? abort(403, 'Patient profile not found.');
    }
}