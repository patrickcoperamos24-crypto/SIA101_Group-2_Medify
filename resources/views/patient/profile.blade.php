@extends('layouts.patient')

@section('title', 'My profile | Medify')

@section('content')
@php
    $input = 'w-full rounded-xl border border-slate-300 bg-white px-4 py-3 outline-none transition focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20';
    $label = 'mb-2 block text-sm font-semibold text-slate-700';
@endphp
<div class="mx-auto max-w-5xl px-5 py-8 sm:px-8">

    <h1 class="text-3xl font-extrabold tracking-tight text-slate-900">My profile</h1>
    <p class="mt-2 text-slate-500">Keep your details up to date. Your doctor can see them when you book an appointment.</p>

    @if (session('success'))
        <div class="mt-6 rounded-xl border border-green-200 bg-green-50 px-5 py-3 text-sm font-medium text-green-800">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mt-6 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
            <p class="mb-1 font-semibold">Please check the following:</p>
            <ul class="list-inside list-disc space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="mt-8 grid gap-6 lg:grid-cols-[18rem_minmax(0,1fr)]">

        {{-- Photo --}}
        <section class="h-fit rounded-3xl bg-white p-6 shadow-sm" x-data="{ preview: null }">
            <h2 class="mb-4 text-center font-extrabold text-slate-900">Profile photo</h2>
            <div class="relative mx-auto size-40">
                <x-patient-photo :patient="$patient" size="size-40" rounded="rounded-3xl" text="text-5xl" />
                <img x-cloak x-show="preview" :src="preview" alt="Preview" class="absolute inset-0 size-40 rounded-3xl object-cover">
            </div>

            <form method="POST" action="{{ route('patient.profile.photo.update') }}" enctype="multipart/form-data" class="mt-5">
                @csrf
                <input type="file" name="photo" required accept="image/png,image/jpeg,image/webp"
                    @change="preview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : null"
                    class="block w-full text-sm text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-blue-50 file:px-3 file:py-2 file:text-sm file:font-semibold file:text-blue-700 hover:file:bg-blue-100">
                <p class="mt-2 text-xs text-slate-500">JPG, PNG or WebP, up to 2 MB, at least 200 x 200 pixels.</p>
                <button type="submit" class="mt-3 w-full rounded-xl bg-blue-700 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-blue-800">
                    Save photo
                </button>
            </form>

            @if ($patient->photo_path)
                <form method="POST" action="{{ route('patient.profile.photo.destroy') }}" class="mt-2"
                    onsubmit="return confirm('Remove your photo?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full rounded-xl border border-red-200 px-4 py-2.5 text-sm font-bold text-red-600 transition hover:bg-red-50">
                        Remove photo
                    </button>
                </form>
            @endif
        </section>

        <div class="space-y-6">

            {{-- Personal information --}}
            <section class="rounded-3xl bg-white p-6 shadow-sm">
                <h2 class="mb-4 text-lg font-extrabold text-slate-900">Personal information</h2>
                <form method="POST" action="{{ route('patient.profile.update') }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="name" class="{{ $label }}">Full name</label>
                            <input id="name" type="text" name="name" value="{{ old('name', $patient->user->name) }}" required class="{{ $input }}">
                        </div>
                        <div>
                            <label for="email" class="{{ $label }}">Email address</label>
                            <input id="email" type="email" name="email" value="{{ old('email', $patient->user->email) }}" required class="{{ $input }}">
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="phone" class="{{ $label }}">Phone number</label>
                            <input id="phone" type="text" name="phone" value="{{ old('phone', $patient->phone) }}" placeholder="09XX XXX XXXX" class="{{ $input }}">
                        </div>
                        <div>
                            <label for="address" class="{{ $label }}">Address</label>
                            <input id="address" type="text" name="address" value="{{ old('address', $patient->address) }}" placeholder="Town, Province" class="{{ $input }}">
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="birth_date" class="{{ $label }}">Date of birth</label>
                            <input id="birth_date" type="date" name="birth_date"
                                value="{{ old('birth_date', $patient->birth_date?->format('Y-m-d')) }}" max="{{ now()->format('Y-m-d') }}" class="{{ $input }}">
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

                    <button type="submit" class="rounded-xl bg-blue-700 px-6 py-3 font-bold text-white shadow-lg shadow-blue-700/25 transition hover:bg-blue-800">
                        Save changes
                    </button>
                </form>
            </section>

            {{-- Password --}}
            <section class="rounded-3xl bg-white p-6 shadow-sm">
                <h2 class="mb-4 text-lg font-extrabold text-slate-900">Change password</h2>

                @if ($errors->password->any())
                    <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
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

                    <button type="submit" class="rounded-xl border border-slate-300 px-6 py-3 font-bold text-slate-700 transition hover:bg-slate-100">
                        Update password
                    </button>
                </form>
            </section>
        </div>
    </div>
</div>
@endsection