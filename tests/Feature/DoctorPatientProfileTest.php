<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesClinicData;
use Tests\TestCase;

class DoctorPatientProfileTest extends TestCase
{
    use RefreshDatabase, CreatesClinicData;

    public function test_doctor_can_open_the_profile_of_their_patient(): void
    {
        $doctor = $this->makeDoctor();
        $patient = $this->makePatient();
        $patient->update(['birth_date' => '1990-01-15', 'sex' => 'female']);
        $this->makeAppointment($patient, $doctor, $this->makeService());

        $this->actingAs($doctor->user)
            ->get(route('doctor.patients.show', $patient))
            ->assertOk()
            ->assertSee('Test Patient')
            ->assertSee('09123456789')
            ->assertSee('Test Address')
            ->assertSee('patient@test.local')
            ->assertSee('Female');
    }

    public function test_doctor_cannot_open_a_patient_without_an_appointment_with_them(): void
    {
        $doctor = $this->makeDoctor();
        $otherDoctor = $this->makeDoctor('other@test.local', 'Dr. Other');
        $patient = $this->makePatient();
        $this->makeAppointment($patient, $otherDoctor, $this->makeService());

        $this->actingAs($doctor->user)
            ->get(route('doctor.patients.show', $patient))
            ->assertNotFound();
    }

    public function test_doctor_only_sees_their_own_appointments_with_the_patient(): void
    {
        $doctorA = $this->makeDoctor();
        $doctorB = $this->makeDoctor('other@test.local', 'Dr. Other');
        $patient = $this->makePatient();
        $service = $this->makeService();

        $this->makeAppointment($patient, $doctorA, $service, 'pending', '10:00', ['notes' => 'note for doctor A']);
        $this->makeAppointment($patient, $doctorB, $service, 'pending', '10:00', ['notes' => 'private note for doctor B']);

        $this->actingAs($doctorA->user)
            ->get(route('doctor.patients.show', $patient))
            ->assertOk()
            ->assertSee('note for doctor A')
            ->assertDontSee('private note for doctor B');
    }

    public function test_patients_and_admins_cannot_open_doctor_patient_pages(): void
    {
        $doctor = $this->makeDoctor();
        $patient = $this->makePatient();
        $this->makeAppointment($patient, $doctor, $this->makeService());

        $this->actingAs($patient->user)->get(route('doctor.patients.show', $patient))->assertForbidden();
        $this->actingAs($patient->user)->get(route('doctor.patients.index'))->assertForbidden();
        $this->actingAs($this->makeAdmin())->get(route('doctor.patients.show', $patient))->assertForbidden();
    }

    public function test_guests_are_sent_to_login(): void
    {
        $patient = $this->makePatient();

        $this->get(route('doctor.patients.index'))->assertRedirect(route('login'));
        $this->get(route('doctor.patients.show', $patient))->assertRedirect(route('login'));
    }

    public function test_patient_list_only_contains_the_doctors_own_patients(): void
    {
        $doctor = $this->makeDoctor();
        $otherDoctor = $this->makeDoctor('other@test.local', 'Dr. Other');
        $service = $this->makeService();

        $mine = $this->makePatient();
        $mine->user->update(['name' => 'Visible Person']);
        $this->makeAppointment($mine, $doctor, $service);

        $theirs = $this->makePatient('theirs@test.local');
        $theirs->user->update(['name' => 'Hidden Person']);
        $this->makeAppointment($theirs, $otherDoctor, $service);

        $this->actingAs($doctor->user)
            ->get(route('doctor.patients.index'))
            ->assertOk()
            ->assertSee('Visible Person')
            ->assertDontSee('Hidden Person');
    }

    public function test_patient_list_can_be_searched(): void
    {
        $doctor = $this->makeDoctor();
        $service = $this->makeService();

        $alice = $this->makePatient('alice@test.local');
        $alice->user->update(['name' => 'Alice Santos']);
        $this->makeAppointment($alice, $doctor, $service, 'pending', '09:00');

        $bob = $this->makePatient('bob@test.local');
        $bob->user->update(['name' => 'Bob Reyes']);
        $this->makeAppointment($bob, $doctor, $service, 'pending', '10:00');

        $this->actingAs($doctor->user)
            ->get(route('doctor.patients.index', ['q' => 'Alice']))
            ->assertSee('Alice Santos')
            ->assertDontSee('Bob Reyes');
    }

    public function test_appointments_page_links_to_the_patient_profile(): void
    {
        $doctor = $this->makeDoctor();
        $patient = $this->makePatient();
        $this->makeAppointment($patient, $doctor, $this->makeService());

        $this->actingAs($doctor->user)
            ->get(route('doctor.appointments.index'))
            ->assertOk()
            ->assertSee(route('doctor.patients.show', $patient), false);
    }
}