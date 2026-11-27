<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Service;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    /** Slots already handed out, so no two demo appointments collide */
    private array $taken = [];

    public function run(): void
    {
        // The base data must exist first; these are all idempotent
        $this->call([AdminSeeder::class, DoctorSeeder::class, ServiceSeeder::class]);

        // Safe to run twice: skip when the demo patients already exist
        if (User::where('email', 'liza.manalo@medify.test')->exists()) {
            return;
        }

        $password = env('SEED_PASSWORD', 'password');

        $juan = User::firstOrCreate(
            ['email' => 'patient@medify.test'],
            ['name' => 'Juan Dela Cruz', 'password' => $password, 'role' => 'patient']
        );
        Patient::firstOrCreate(
            ['user_id' => $juan->id],
            ['phone' => '09123456789', 'address' => 'Polangui, Albay']
        );

        $people = [
            ['Liza Manalo', 'liza.manalo@medify.test', '09171230001', 'Polangui, Albay', 'female', '1994-03-12'],
            ['Mark Villanueva', 'mark.villanueva@medify.test', '09171230002', 'Ligao, Albay', 'male', '1988-07-21'],
            ['Joy Bautista', 'joy.bautista@medify.test', '09171230003', 'Oas, Albay', 'female', '2001-11-05'],
            ['Carlo Mendoza', 'carlo.mendoza@medify.test', '09171230004', 'Libon, Albay', 'male', '2015-02-18'],
            ['Rina Aquino', 'rina.aquino@medify.test', '09171230005', 'Polangui, Albay', 'female', '1992-09-30'],
            ['Paolo Santiago', 'paolo.santiago@medify.test', '09171230006', 'Daraga, Albay', 'male', '1979-05-14'],
        ];

        foreach ($people as [$name, $email, $phone, $address, $sex, $birth]) {
            $user = User::create([
                'name' => $name,
                'email' => $email,
                'password' => $password,
                'role' => 'patient',
            ]);

            Patient::create([
                'user_id' => $user->id,
                'phone' => $phone,
                'address' => $address,
                'sex' => $sex,
                'birth_date' => $birth,
            ]);
        }

        // [patient email, doctor email, service, status, day offset, slot index, notes, reason]
        $appointments = [
            // Completed (past)
            ['patient@medify.test', 'maria.santos@medify.test', 'General Consultation', 'completed', -10, 0, 'Follow-up on cough and cold.', null],
            ['liza.manalo@medify.test', 'maria.santos@medify.test', 'Medical Certificate', 'completed', -8, 1, 'Needs a certificate for work.', null],
            ['mark.villanueva@medify.test', 'daniel.garcia@medify.test', 'Laboratory Request', 'completed', -6, 2, null, null],
            ['joy.bautista@medify.test', 'ana.cruz@medify.test', 'Dental Check-up', 'completed', -12, 0, 'Routine cleaning.', null],
            ['carlo.mendoza@medify.test', 'jose.reyes@medify.test', 'Pediatric Check-up', 'completed', -5, 0, 'Yearly check-up.', null],
            ['rina.aquino@medify.test', 'sofia.mendoza@medify.test', 'General Consultation', 'completed', -4, 1, 'Skin rash on the arms.', null],

            // Approved (upcoming)
            ['patient@medify.test', 'maria.santos@medify.test', 'General Consultation', 'approved', 3, 2, 'Persistent cough.', null],
            ['liza.manalo@medify.test', 'maria.santos@medify.test', 'General Consultation', 'approved', 2, 3, null, null],
            ['mark.villanueva@medify.test', 'ana.cruz@medify.test', 'Dental Check-up', 'approved', 4, 1, 'Tooth sensitivity.', null],
            ['paolo.santiago@medify.test', 'daniel.garcia@medify.test', 'Laboratory Request', 'approved', 5, 0, 'Blood sugar and cholesterol test.', null],
            ['rina.aquino@medify.test', 'rafael.torres@medify.test', 'General Consultation', 'approved', 2, 0, null, null],
            ['joy.bautista@medify.test', 'sofia.mendoza@medify.test', 'General Consultation', 'approved', 6, 2, 'Acne consultation.', null],

            // Pending (upcoming, waiting for the doctor; Maria has three to act on)
            ['mark.villanueva@medify.test', 'maria.santos@medify.test', 'General Consultation', 'pending', 4, 0, 'Headache for three days.', null],
            ['paolo.santiago@medify.test', 'maria.santos@medify.test', 'Medical Certificate', 'pending', 5, 1, 'Certificate for a travel requirement.', null],
            ['carlo.mendoza@medify.test', 'maria.santos@medify.test', 'General Consultation', 'pending', 7, 2, 'Fever since last night.', null],
            ['liza.manalo@medify.test', 'ana.cruz@medify.test', 'Dental Check-up', 'pending', 3, 3, null, null],
            ['rina.aquino@medify.test', 'daniel.garcia@medify.test', 'Laboratory Request', 'pending', 6, 1, null, null],
            ['joy.bautista@medify.test', 'rafael.torres@medify.test', 'General Consultation', 'pending', 8, 1, 'Prenatal consultation.', null],

            // Rejected (with the doctor's reason)
            ['paolo.santiago@medify.test', 'jose.reyes@medify.test', 'Pediatric Check-up', 'rejected', -2, 1, null, 'The doctor is not available on that day. Please rebook on another date.'],
            ['carlo.mendoza@medify.test', 'ana.cruz@medify.test', 'Dental Check-up', 'rejected', -3, 0, null, 'The clinic is closed for maintenance on that day.'],

            // Cancelled (with the cancel reason)
            ['patient@medify.test', 'ana.cruz@medify.test', 'Dental Check-up', 'cancelled', 9, 2, null, 'I have a schedule conflict.'],
            ['mark.villanueva@medify.test', 'sofia.mendoza@medify.test', 'General Consultation', 'cancelled', -7, 0, null, 'Feeling better, no need for a visit.'],
        ];

        foreach ($appointments as [$patientEmail, $doctorEmail, $serviceName, $status, $offset, $slot, $notes, $reason]) {
            $patient = Patient::whereHas('user', fn ($q) => $q->where('email', $patientEmail))->firstOrFail();
            $doctor = Doctor::with('schedules')->whereHas('user', fn ($q) => $q->where('email', $doctorEmail))->firstOrFail();
            $service = Service::where('service_name', $serviceName)->firstOrFail();

            [$date, $time] = $this->place($doctor, $offset, $slot, $patient->id);

            Appointment::create([
                'patient_id' => $patient->id,
                'doctor_id' => $doctor->id,
                'service_id' => $service->id,
                'appointment_date' => $date,
                'appointment_time' => $time,
                'status' => $status,
                'notes' => $notes,
                'reason' => $reason,
                // Only open appointments hold the slot, exactly like the real app
                'slot_lock' => in_array($status, ['pending', 'approved'], true)
                    ? $doctor->id.'-'.$date.'-'.$time
                    : null,
            ]);
        }
    }

    /**
     * Find a date and time that falls on one of the doctor's working days,
     * inside the doctor's hours, and that nobody has used yet.
     */
    private function place(Doctor $doctor, int $offset, int $slot, int $patientId): array
    {
        $schedules = $doctor->schedules->keyBy('available_day');
        $step = $offset < 0 ? -1 : 1;
        $date = now()->startOfDay()->addDays($offset);

        while (! $schedules->has($date->format('l'))) {
            $date->addDays($step);
        }

        while (true) {
            $schedule = $schedules->get($date->format('l'));
            $time = Carbon::parse($schedule->start_time)->addMinutes($slot * Doctor::SLOT_MINUTES);

            if ($time->lt(Carbon::parse($schedule->end_time))) {
                $day = $date->toDateString();
                $doctorKey = $doctor->id.'-'.$day.'-'.$time->format('H:i');
                $patientKey = 'p'.$patientId.'-'.$day.'-'.$time->format('H:i');

                if (! isset($this->taken[$doctorKey]) && ! isset($this->taken[$patientKey])) {
                    $this->taken[$doctorKey] = $this->taken[$patientKey] = true;

                    return [$day, $time->format('H:i')];
                }

                $slot++;

                continue;
            }

            // No room left that day: move to the next working day
            $slot = 0;
            do {
                $date->addDays($step);
            } while (! $schedules->has($date->format('l')));
        }
    }
}