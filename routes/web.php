<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Patient;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login')->name('home');

// Guests only
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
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
});

// Doctor area (placeholder until the doctor backend step)
Route::middleware(['auth', 'role:doctor'])->prefix('doctor')->name('doctor.')->group(function () {
    Route::get('/dashboard', fn () => 'Doctor dashboard (placeholder)')->name('dashboard');
});

// Admin area (placeholder until the admin backend step)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', fn () => 'Admin dashboard (placeholder)')->name('dashboard');
});