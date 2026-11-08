<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesClinicData;
use Tests\TestCase;

class AdminActionsTest extends TestCase
{
    use RefreshDatabase, CreatesClinicData;

    public function test_admin_can_cancel_an_appointment_and_free_the_slot(): void
    {
        $admin = $this->makeAdmin();
        $appointment = $this->makeAppointment($this->makePatient(), $this->makeDoctor(), $this->makeService(), 'approved');

        $this->actingAs($admin)
            ->patch(route('admin.appointments.cancel', $appointment))
            ->assertSessionHas('success');

        $appointment->refresh();
        $this->assertSame('cancelled', $appointment->status);
        $this->assertSame('Cancelled by admin', $appointment->reason);
        $this->assertNull($appointment->slot_lock);
    }

    public function test_admin_cannot_cancel_a_completed_appointment(): void
    {
        $admin = $this->makeAdmin();
        $appointment = $this->makeAppointment($this->makePatient(), $this->makeDoctor(), $this->makeService(), 'completed');

        $this->actingAs($admin)
            ->patch(route('admin.appointments.cancel', $appointment))
            ->assertSessionHasErrors('appointment');

        $this->assertSame('completed', $appointment->fresh()->status);
    }

    public function test_admin_can_filter_appointments_by_status(): void
    {
        $admin = $this->makeAdmin();
        $doctor = $this->makeDoctor();
        $patient = $this->makePatient();
        $service = $this->makeService();

        $this->makeAppointment($patient, $doctor, $service, 'pending', '09:00');
        $this->makeAppointment($patient, $doctor, $service, 'completed', '09:30');

        $this->actingAs($admin)
            ->get(route('admin.appointments.index', ['status' => 'completed']))
            ->assertOk()
            ->assertViewHas('appointments', fn ($page) => $page->count() === 1);
    }

    public function test_admin_can_add_a_doctor_who_can_log_in(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin)->post(route('admin.doctors.store'), [
            'name' => 'Dr. New Doctor',
            'email' => 'new.doctor@test.local',
            'specialization' => 'Cardiology',
            'password' => 'password123',
        ])->assertRedirect(route('admin.doctors.index'));

        $this->assertDatabaseHas('users', ['email' => 'new.doctor@test.local', 'role' => 'doctor']);
        $this->assertDatabaseHas('doctors', ['specialization' => 'Cardiology', 'is_active' => true]);
    }

    public function test_admin_can_deactivate_a_doctor_and_patients_stop_seeing_them(): void
    {
        $admin = $this->makeAdmin();
        $doctor = $this->makeDoctor();

        $this->actingAs($admin)->put(route('admin.doctors.update', $doctor), [
            'name' => $doctor->user->name,
            'email' => $doctor->user->email,
            'specialization' => $doctor->specialization,
            // is_active left out = unchecked
        ])->assertRedirect(route('admin.doctors.index'));

        $this->assertFalse($doctor->fresh()->is_active);

        $patient = $this->makePatient();
        $this->actingAs($patient->user)
            ->get(route('patient.doctors.index'))
            ->assertViewHas('doctors', fn ($doctors) => $doctors->isEmpty());
    }

    public function test_service_with_appointments_cannot_be_deleted(): void
    {
        $admin = $this->makeAdmin();
        $service = $this->makeService();
        $this->makeAppointment($this->makePatient(), $this->makeDoctor(), $service);

        $this->actingAs($admin)
            ->delete(route('admin.services.destroy', $service))
            ->assertSessionHasErrors('service');

        $this->assertNotNull(Service::find($service->id));
    }

    public function test_admin_can_create_and_delete_an_unused_service(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin)->post(route('admin.services.store'), [
            'service_name' => 'X-Ray',
            'price' => 450,
            'is_active' => 1,
        ])->assertRedirect(route('admin.services.index'));

        $service = Service::where('service_name', 'X-Ray')->first();
        $this->assertNotNull($service);

        $this->actingAs($admin)->delete(route('admin.services.destroy', $service));
        $this->assertNull(Service::find($service->id));
    }

    public function test_admin_can_delete_a_patient_account(): void
    {
        $admin = $this->makeAdmin();
        $patient = $this->makePatient();

        $this->actingAs($admin)->delete(route('admin.patients.destroy', $patient));

        $this->assertNull(User::find($patient->user_id));
    }
}