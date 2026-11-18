<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\CreatesClinicData;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase, CreatesClinicData;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    private function patientInfo(array $override = []): array
    {
        return array_merge([
            'name' => 'Updated Patient',
            'email' => 'updated.patient@test.local',
            'phone' => '0917 555 1234',
            'address' => 'Polangui, Albay',
            'birth_date' => '1999-05-20',
            'sex' => 'female',
        ], $override);
    }

    public function test_patient_can_open_the_profile_page(): void
    {
        $patient = $this->makePatient();

        $this->actingAs($patient->user)
            ->get(route('patient.profile.edit'))
            ->assertOk()
            ->assertSee('My profile')
            ->assertSee('Test Patient');
    }

    public function test_patient_can_update_personal_information(): void
    {
        $patient = $this->makePatient();

        $this->actingAs($patient->user)
            ->put(route('patient.profile.update'), $this->patientInfo())
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('users', ['id' => $patient->user_id, 'name' => 'Updated Patient', 'email' => 'updated.patient@test.local']);
        $this->assertDatabaseHas('patients', [
            'id' => $patient->id,
            'phone' => '0917 555 1234',
            'address' => 'Polangui, Albay',
            'birth_date' => '1999-05-20',
            'sex' => 'female',
        ]);
    }

    public function test_patient_cannot_take_another_accounts_email(): void
    {
        $patient = $this->makePatient();
        $doctor = $this->makeDoctor();

        $this->actingAs($patient->user)
            ->put(route('patient.profile.update'), $this->patientInfo(['email' => $doctor->user->email]))
            ->assertSessionHasErrors('email');
    }

    public function test_patient_can_keep_their_own_email(): void
    {
        $patient = $this->makePatient();

        $this->actingAs($patient->user)
            ->put(route('patient.profile.update'), $this->patientInfo(['email' => $patient->user->email]))
            ->assertSessionHasNoErrors();
    }

    public function test_invalid_phone_and_future_birth_date_are_rejected(): void
    {
        $patient = $this->makePatient();

        $this->actingAs($patient->user)
            ->put(route('patient.profile.update'), $this->patientInfo([
                'phone' => 'abc',
                'birth_date' => now()->addDay()->format('Y-m-d'),
            ]))
            ->assertSessionHasErrors(['phone', 'birth_date']);
    }

    public function test_patient_can_upload_replace_and_remove_a_photo(): void
    {
        $patient = $this->makePatient();

        $this->actingAs($patient->user)
            ->post(route('patient.profile.photo.update'), ['photo' => UploadedFile::fake()->image('a.jpg', 400, 400)])
            ->assertRedirect();
        $first = $patient->fresh()->photo_path;
        $this->assertNotNull($first);
        Storage::disk('public')->assertExists($first);
        $this->assertStringContainsString('/storage/patients/', $patient->fresh()->photo_url);

        $this->actingAs($patient->user)
            ->post(route('patient.profile.photo.update'), ['photo' => UploadedFile::fake()->image('b.jpg', 400, 400)]);
        $second = $patient->fresh()->photo_path;
        Storage::disk('public')->assertMissing($first);
        Storage::disk('public')->assertExists($second);

        $this->actingAs($patient->user)->delete(route('patient.profile.photo.destroy'))->assertRedirect();
        $this->assertNull($patient->fresh()->photo_path);
        Storage::disk('public')->assertMissing($second);
    }

    public function test_patient_photo_must_be_an_image(): void
    {
        $patient = $this->makePatient();

        $this->actingAs($patient->user)
            ->post(route('patient.profile.photo.update'), [
                'photo' => UploadedFile::fake()->create('notes.pdf', 100, 'application/pdf'),
            ])
            ->assertSessionHasErrors('photo');
    }

    public function test_patient_can_change_the_password(): void
    {
        $patient = $this->makePatient();

        $this->actingAs($patient->user)
            ->put(route('patient.profile.password'), [
                'current_password' => 'password',
                'password' => 'newpassword123',
                'password_confirmation' => 'newpassword123',
            ])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success');

        $this->assertTrue(Hash::check('newpassword123', $patient->user->fresh()->password));
    }

    public function test_wrong_current_password_is_rejected(): void
    {
        $patient = $this->makePatient();

        $this->actingAs($patient->user)
            ->put(route('patient.profile.password'), [
                'current_password' => 'not-my-password',
                'password' => 'newpassword123',
                'password_confirmation' => 'newpassword123',
            ])
            ->assertSessionHasErrors('current_password', null, 'password');

        $this->assertTrue(Hash::check('password', $patient->user->fresh()->password));
    }

    public function test_new_password_must_match_its_confirmation(): void
    {
        $patient = $this->makePatient();

        $this->actingAs($patient->user)
            ->put(route('patient.profile.password'), [
                'current_password' => 'password',
                'password' => 'newpassword123',
                'password_confirmation' => 'different12345',
            ])
            ->assertSessionHasErrors('password', null, 'password');
    }

    public function test_profile_pages_are_limited_to_their_own_role(): void
    {
        $patient = $this->makePatient();
        $doctor = $this->makeDoctor();

        $this->actingAs($doctor->user)->get(route('patient.profile.edit'))->assertForbidden();
        $this->actingAs($patient->user)->get(route('doctor.profile.edit'))->assertForbidden();
    }

    public function test_doctor_can_update_profile_but_not_the_specialization(): void
    {
        $doctor = $this->makeDoctor();

        $this->actingAs($doctor->user)
            ->put(route('doctor.profile.update'), [
                'name' => 'Dr. Updated Name',
                'email' => 'updated.doctor@test.local',
                'phone' => '0917 123 4567',
                'bio' => 'Ten years of experience.',
                'specialization' => 'Hacker',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('users', ['id' => $doctor->user_id, 'name' => 'Dr. Updated Name', 'email' => 'updated.doctor@test.local']);
        $this->assertDatabaseHas('doctors', [
            'id' => $doctor->id,
            'phone' => '0917 123 4567',
            'bio' => 'Ten years of experience.',
            'specialization' => 'General Medicine',
        ]);
    }

    public function test_doctor_can_change_the_password(): void
    {
        $doctor = $this->makeDoctor();

        $this->actingAs($doctor->user)
            ->put(route('doctor.profile.password'), [
                'current_password' => 'password',
                'password' => 'newpassword123',
                'password_confirmation' => 'newpassword123',
            ])
            ->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check('newpassword123', $doctor->user->fresh()->password));
    }

    public function test_guests_are_sent_to_login_for_profile_pages(): void
    {
        $this->get(route('patient.profile.edit'))->assertRedirect(route('login'));
        $this->get(route('doctor.profile.edit'))->assertRedirect(route('login'));
    }
}