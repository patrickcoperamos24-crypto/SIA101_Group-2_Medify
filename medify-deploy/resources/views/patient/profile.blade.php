@extends('layouts.patient')

@section('title', 'My profile | Medify')

@section('content')
@php
    $input = 'field';
    $label = 'field-label';
    $startTab = $errors->password->any() ? 'security' : 'details';
@endphp
<div class="mx-auto max-w-6xl px-4 py-8 sm:px-8" x-data="{ tab: '{{ $startTab }}' }">

    <x-page-header eyebrow="Patient portal" title="My profile"
        subtitle="Keep your details up to date. Your doctor can see them when you book an appointment." />

    @if ($errors->any() && ! $errors->password->any())
        <div class="mb-6 flex items-start gap-3 rounded-2xl border border-rose-200 bg-rose-50 px-5 py-4 text-sm text-rose-600">
            <x-icon name="warning" class="mt-0.5 size-5" />
            <div>
                <p class="mb-1.5 font-bold">Please check the following:</p>
                <ul class="list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div class="grid items-start gap-6 lg:grid-cols-[19rem_minmax(0,1fr)]">

        {{-- ================= Identity ================= --}}
        <aside class="space-y-6 lg:sticky lg:top-6">
            <section class="card overflow-hidden !p-0" x-data="{ preview: null, change: false }">
                <div class="h-24 bg-linear-to-br from-brand-600 to-brand-900"></div>
                <div class="-mt-14 px-6 pb-6 text-center">
                    <div class="relative mx-auto size-28">
                        <x-patient-photo :patient="$patient" size="size-28" rounded="rounded-3xl" text="text-4xl" class="ring-4 ring-white" />
                        <img x-cloak x-show="preview" :src="preview" alt="Preview" class="absolute inset-0 size-28 rounded-3xl object-cover ring-4 ring-white">
                    </div>
                    <h2 class="!mb-0 !mt-4 text-xl font-extrabold text-slate-900">{{ $patient->user->name }}</h2>
                    <p class="text-sm text-slate-500">
                        {{ $patient->birth_date ? $patient->birth_date->age.' years old' : 'Age not provided' }}
                        @if ($patient->sex) &middot; {{ ucfirst($patient->sex) }} @endif
                    </p>

                    <ul class="mt-5 space-y-3 text-left text-sm">
                        <li class="flex items-center gap-3"><span class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-brand-700"><x-icon name="envelope" class="size-4" /></span><span class="min-w-0 truncate text-slate-700">{{ $patient->user->email }}</span></li>
                        <li class="flex items-center gap-3"><span class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-brand-700"><x-icon name="user" class="size-4" /></span><span class="text-slate-700">{{ $patient->phone ?: 'No phone added' }}</span></li>
                        <li class="flex items-center gap-3"><span class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-brand-700"><x-icon name="home" class="size-4" /></span><span class="text-slate-700">{{ $patient->address ?: 'No address added' }}</span></li>
                    </ul>

                    <button type="button" @click="change = !change" class="btn btn-outline mt-5 w-full" x-text="change ? 'Close photo options' : 'Change photo'">Change photo</button>

                    <div x-show="change" x-cloak x-transition class="text-left">
                        <form method="POST" action="{{ route('patient.profile.photo.update') }}" enctype="multipart/form-data" class="mt-4">
                            @csrf
                            <input type="file" name="photo" required accept="image/png,image/jpeg,image/webp"
                                @change="preview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : null"
                                class="field">
                            <p class="mt-2 text-xs text-slate-500">JPG, PNG or WebP, up to 2 MB, at least 200 x 200 pixels.</p>
                            <button type="submit" class="btn btn-primary mt-3 w-full">Save photo</button>
                        </form>

                        @if ($patient->photo_path)
                            <form method="POST" action="{{ route('patient.profile.photo.destroy') }}" class="mt-2"
                                onsubmit="return confirm('Remove your photo?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger w-full">Remove photo</button>
                            </form>
                        @endif
                    </div>
                </div>
            </section>
        </aside>

        {{-- ================= Editing ================= --}}
        <div class="min-w-0">
            <div class="mb-5 inline-flex rounded-2xl bg-white p-1.5 shadow-card ring-1 ring-brand-100/70" role="tablist">
                @foreach ([['details', 'Personal details', 'user'], ['security', 'Password & security', 'shield']] as [$key, $text, $icon])
                    <button type="button" role="tab" @click="tab = '{{ $key }}'" :aria-selected="tab === '{{ $key }}'"
                        class="flex items-center gap-2 rounded-xl px-4 py-2 text-sm font-semibold transition duration-200"
                        :class="tab === '{{ $key }}' ? 'bg-brand-700 text-white shadow-md shadow-brand-700/25' : 'text-slate-600 hover:bg-brand-50'">
                        <x-icon name="{{ $icon }}" class="size-4" /> {{ $text }}
                    </button>
                @endforeach
            </div>

            {{-- Personal information --}}
            <section class="card" x-show="tab === 'details'" x-transition.opacity>
                <form method="POST" action="{{ route('patient.profile.update') }}" class="space-y-8">
                    @csrf
                    @method('PUT')

                    <div>
                        <h2 class="text-lg font-extrabold text-slate-900">Account</h2>
                        <p class="mb-4 text-sm text-slate-500">How you appear to the clinic and how we reach you.</p>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="name" class="{{ $label }}">Full name</label>
                                <input id="name" type="text" name="name" value="{{ old('name', $patient->user->name) }}" required class="{{ $input }}" @error('name') aria-invalid="true" @enderror>
                            </div>
                            <div>
                                <label for="email" class="{{ $label }}">Email address</label>
                                <input id="email" type="email" name="email" value="{{ old('email', $patient->user->email) }}" required class="{{ $input }}" @error('email') aria-invalid="true" @enderror>
                            </div>
                            <div>
                                <label for="phone" class="{{ $label }}">Phone number</label>
                                <input id="phone" type="text" name="phone" value="{{ old('phone', $patient->phone) }}" placeholder="09XX XXX XXXX" class="{{ $input }}" @error('phone') aria-invalid="true" @enderror>
                            </div>
                            <div>
                                <label for="address" class="{{ $label }}">Address</label>
                                <input id="address" type="text" name="address" value="{{ old('address', $patient->address) }}" placeholder="Town, Province" class="{{ $input }}" @error('address') aria-invalid="true" @enderror>
                            </div>
                        </div>
                    </div>

                    <div class="border-t border-slate-100 pt-8">
                        <h2 class="text-lg font-extrabold text-slate-900">Personal information</h2>
                        <p class="mb-4 text-sm text-slate-500">Helps your doctor prepare for your visit.</p>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="birth_date" class="{{ $label }}">Date of birth</label>
                                <input id="birth_date" type="date" name="birth_date"
                                    value="{{ old('birth_date', $patient->birth_date?->format('Y-m-d')) }}" max="{{ now()->format('Y-m-d') }}" class="{{ $input }}" @error('birth_date') aria-invalid="true" @enderror>
                            </div>
                            <div>
                                <label for="sex" class="{{ $label }}">Sex</label>
                                <select id="sex" name="sex" class="{{ $input }}">
                                    <option value="">Prefer not to say</option>
                                    @foreach (['male' => 'Male', 'female' => 'Female', 'other' => 'Other'] as $value => $text)
                                        <option value="{{ $value }}" @selected(old('sex', $patient->sex) === $value)>{{ $text }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end border-t border-slate-100 pt-6">
                        <button type="submit" class="btn btn-primary btn-lg">Save changes</button>
                    </div>
                </form>
            </section>

            {{-- Password --}}
            <section class="card" x-show="tab === 'security'" x-cloak x-transition.opacity>
                <h2 class="text-lg font-extrabold text-slate-900">Change password</h2>
                <p class="mb-5 text-sm text-slate-500">Use at least 8 characters. You will stay signed in on this device.</p>

                @if ($errors->password->any())
                    <div class="mb-5 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-600">
                        @foreach ($errors->password->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('patient.profile.password') }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="current_password" class="{{ $label }}">Current password</label>
                        <input id="current_password" type="password" name="current_password" required autocomplete="current-password" class="{{ $input }}">
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="new_password" class="{{ $label }}">New password</label>
                            <input id="new_password" type="password" name="password" required autocomplete="new-password" placeholder="At least 8 characters" class="{{ $input }}">
                        </div>
                        <div>
                            <label for="new_password_confirmation" class="{{ $label }}">Confirm new password</label>
                            <input id="new_password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="{{ $input }}">
                        </div>
                    </div>

                    <div class="flex justify-end border-t border-slate-100 pt-6">
                        <button type="submit" class="btn btn-primary btn-lg">Update password</button>
                    </div>
                </form>
            </section>
        </div>
    </div>
</div>
@endsection
