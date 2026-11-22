<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Doctor;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Patient;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\DoctorApplicationController;
use App\Http\Controllers\HomeController;

    Route::get('/', [HomeController::class, 'index'])->name('home');

// Guests only
    Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/join-as-doctor', [DoctorApplicationController::class, 'create'])->name('doctor-application.create');
    Route::post('/join-as-doctor', [DoctorApplicationController::class, 'store'])
        ->middleware('throttle:5,10')
        ->name('doctor-application.store');
    Route::get('/join-as-doctor/received', [DoctorApplicationController::class, 'received'])->name('doctor-application.received');
});

    Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Patient area
    Route::middleware(['auth', 'role:patient'])->prefix('patient')->name('patient.')->group(function () {
    Route::get('/dashboard', [Patient\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/doctors', [Patient\DoctorController::class, 'index'])->name('doctors.index');

    Route::get('/appointments', [Patient\AppointmentController::class, 'index'])->name('appointments.index');
    Route::get('/appointments/create', [Patient\AppointmentController::class, 'create'])->name('appointments.create');
    Route::get('/appointments/slots', [Patient\AppointmentController::class, 'slots'])->name('appointments.slots');
    Route::post('/appointments', [Patient\AppointmentController::class, 'store'])->name('appointments.store');
    Route::patch('/appointments/{appointment}/cancel', [Patient\AppointmentController::class, 'cancel'])->name('appointments.cancel');

    Route::get('/profile', [Patient\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [Patient\ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [Patient\ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::post('/profile/photo', [Patient\ProfileController::class, 'updatePhoto'])->name('profile.photo.update');
    Route::delete('/profile/photo', [Patient\ProfileController::class, 'destroyPhoto'])->name('profile.photo.destroy');
});

// Doctor area
    Route::middleware(['auth', 'role:doctor'])->prefix('doctor')->name('doctor.')->group(function () {
    Route::get('/dashboard', [Doctor\DashboardController::class, 'index'])->name('dashboard');

    Route::get('/appointments', [Doctor\AppointmentController::class, 'index'])->name('appointments.index');
    Route::patch('/appointments/{appointment}/approve', [Doctor\AppointmentController::class, 'approve'])->name('appointments.approve');
    Route::patch('/appointments/{appointment}/reject', [Doctor\AppointmentController::class, 'reject'])->name('appointments.reject');
    Route::patch('/appointments/{appointment}/complete', [Doctor\AppointmentController::class, 'complete'])->name('appointments.complete');

    Route::get('/schedule', [Doctor\ScheduleController::class, 'index'])->name('schedule.index');
    Route::post('/schedule', [Doctor\ScheduleController::class, 'store'])->name('schedule.store');
    Route::delete('/schedule/{schedule}', [Doctor\ScheduleController::class, 'destroy'])->name('schedule.destroy');

    Route::get('/profile', [Doctor\ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile/photo', [Doctor\ProfileController::class, 'updatePhoto'])->name('profile.photo.update');
    Route::delete('/profile/photo', [Doctor\ProfileController::class, 'destroyPhoto'])->name('profile.photo.destroy');

    Route::put('/profile', [Doctor\ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [Doctor\ProfileController::class, 'updatePassword'])->name('profile.password');

    Route::get('/patients', [Doctor\PatientController::class, 'index'])->name('patients.index');
    Route::get('/patients/{patient}', [Doctor\PatientController::class, 'show'])->name('patients.show');
});

// Admin area
    Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::get('/appointments', [Admin\AppointmentController::class, 'index'])->name('appointments.index');
    Route::patch('/appointments/{appointment}/cancel', [Admin\AppointmentController::class, 'cancel'])->name('appointments.cancel');

    Route::resource('patients', Admin\PatientController::class)->only(['index', 'edit', 'update', 'destroy']);
    Route::resource('doctors', Admin\DoctorController::class)->only(['index', 'create', 'store', 'edit', 'update']);
    Route::resource('services', Admin\ServiceController::class)->except(['show']);

    Route::get('/applications', [Admin\DoctorApplicationController::class, 'index'])->name('applications.index');
    Route::get('/applications/{application}', [Admin\DoctorApplicationController::class, 'show'])->name('applications.show');
    Route::get('/applications/{application}/license', [Admin\DoctorApplicationController::class, 'license'])->name('applications.license');
    Route::patch('/applications/{application}/approve', [Admin\DoctorApplicationController::class, 'approve'])->name('applications.approve');
    Route::patch('/applications/{application}/reject', [Admin\DoctorApplicationController::class, 'reject'])->name('applications.reject');
});