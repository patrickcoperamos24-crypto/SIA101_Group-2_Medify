<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\CreatesClinicData;
use Tests\TestCase;

class DoctorPhotoTest extends TestCase
{
    use RefreshDatabase, CreatesClinicData;

    public function test_doctor_can_upload_a_profile_photo(): void
    {
        Storage::fake('public');
        $doctor = $this->makeDoctor();

        $this->actingAs($doctor->user)
            ->post(route('doctor.profile.photo.update'), [
                'photo' => UploadedFile::fake()->image('me.jpg', 400, 400),
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $doctor->refresh();
        $this->assertNotNull($doctor->photo_path);
        Storage::disk('public')->assertExists($doctor->photo_path);
        $this->assertStringContainsString('/storage/doctors/', $doctor->photo_url);
    }

    public function test_new_photo_replaces_the_old_file(): void
    {
        Storage::fake('public');
        $doctor = $this->makeDoctor();

        $this->actingAs($doctor->user)->post(route('doctor.profile.photo.update'), [
            'photo' => UploadedFile::fake()->image('first.jpg', 400, 400),
        ]);
        $oldPath = $doctor->fresh()->photo_path;

        $this->actingAs($doctor->user)->post(route('doctor.profile.photo.update'), [
            'photo' => UploadedFile::fake()->image('second.jpg', 400, 400),
        ]);

        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($doctor->fresh()->photo_path);
    }

    public function test_non_image_files_are_rejected(): void
    {
        Storage::fake('public');
        $doctor = $this->makeDoctor();

        $this->actingAs($doctor->user)
            ->post(route('doctor.profile.photo.update'), [
                'photo' => UploadedFile::fake()->create('notes.pdf', 100, 'application/pdf'),
            ])
            ->assertSessionHasErrors('photo');

        $this->assertNull($doctor->fresh()->photo_path);
    }

    public function test_photo_over_2mb_is_rejected(): void
    {
        Storage::fake('public');
        $doctor = $this->makeDoctor();

        $this->actingAs($doctor->user)
            ->post(route('doctor.profile.photo.update'), [
                'photo' => UploadedFile::fake()->image('big.jpg', 400, 400)->size(3000),
            ])
            ->assertSessionHasErrors('photo');
    }

    public function test_doctor_can_remove_the_photo(): void
    {
        Storage::fake('public');
        $doctor = $this->makeDoctor();

        $this->actingAs($doctor->user)->post(route('doctor.profile.photo.update'), [
            'photo' => UploadedFile::fake()->image('me.jpg', 400, 400),
        ]);
        $path = $doctor->fresh()->photo_path;

        $this->actingAs($doctor->user)->delete(route('doctor.profile.photo.destroy'))->assertRedirect();

        $this->assertNull($doctor->fresh()->photo_path);
        Storage::disk('public')->assertMissing($path);
    }

    public function test_patients_cannot_upload_a_doctor_photo(): void
    {
        $patient = $this->makePatient();

        $this->actingAs($patient->user)
            ->post(route('doctor.profile.photo.update'), [
                'photo' => UploadedFile::fake()->image('me.jpg', 400, 400),
            ])
            ->assertForbidden();
    }

    public function test_photo_url_is_null_when_no_photo_is_uploaded(): void
    {
        $doctor = $this->makeDoctor();

        $this->assertNull($doctor->photo_url);
    }
}