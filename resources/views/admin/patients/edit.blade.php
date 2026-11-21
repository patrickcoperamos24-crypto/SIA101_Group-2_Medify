@extends('layouts.admin')
@section('title', 'Edit patient')
@section('content')
    <x-page-header title="Edit patient" subtitle="Update this patient's account and contact details."
        :back="route('admin.patients.index')" back-label="Back to patients" />

    <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_19rem]">
        <form method="POST" action="{{ route('admin.patients.update', $patient) }}" class="card !p-6 sm:!p-8">
            @csrf @method('PUT')
            <div class="space-y-8">
                <div>
                    <h2 class="text-lg font-extrabold text-slate-900">Account</h2>
                    <p class="mb-4 text-sm text-slate-500">Sign-in details for this patient.</p>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="name" class="field-label">Name</label>
                            <input id="name" name="name" value="{{ old('name', $patient->user->name) }}" required class="field" @error('name') aria-invalid="true" @enderror>
                        </div>
                        <div>
                            <label for="email" class="field-label">Email</label>
                            <input id="email" type="email" name="email" value="{{ old('email', $patient->user->email) }}" required class="field" @error('email') aria-invalid="true" @enderror>
                        </div>
                        <div class="sm:col-span-2">
                            <label for="password" class="field-label">New password (leave blank to keep)</label>
                            <input id="password" type="password" name="password" class="field" @error('password') aria-invalid="true" @enderror>
                        </div>
                    </div>
                </div>

                <div class="border-t border-slate-100 pt-8">
                    <h2 class="text-lg font-extrabold text-slate-900">Contact</h2>
                    <p class="mb-4 text-sm text-slate-500">How the clinic can reach this patient.</p>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="phone" class="field-label">Phone</label>
                            <input id="phone" name="phone" value="{{ old('phone', $patient->phone) }}" class="field" @error('phone') aria-invalid="true" @enderror>
                        </div>
                        <div>
                            <label for="address" class="field-label">Address</label>
                            <input id="address" name="address" value="{{ old('address', $patient->address) }}" class="field" @error('address') aria-invalid="true" @enderror>
                        </div>
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-end gap-3 border-t border-slate-100 pt-6">
                    <a href="{{ route('admin.patients.index') }}" class="btn btn-outline">Back</a>
                    <button class="btn btn-primary btn-lg">Save</button>
                </div>
            </div>
        </form>

        <aside class="card lg:sticky lg:top-24">
            <x-patient-photo :patient="$patient" size="size-20" rounded="rounded-3xl" text="text-3xl" />
            <h2 class="!mb-0 !mt-4 text-base font-extrabold text-slate-900">{{ $patient->user->name }}</h2>
            <p class="text-sm text-slate-500">{{ $patient->user->email }}</p>
            <p class="!mb-0 !mt-4 rounded-2xl bg-brand-50/70 p-3.5 text-xs leading-relaxed text-slate-500">Patients manage their own photo and personal details from their portal.</p>
        </aside>
    </div>
@endsection
