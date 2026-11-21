@extends('layouts.doctor')
@section('title', 'My profile')
@section('content')
@php $startTab = $errors->password->any() ? 'security' : 'details'; @endphp
<div x-data="{ tab: '{{ $startTab }}' }">

    <x-page-header title="My profile"
        subtitle="Patients see your photo, name, specialization and short bio on the doctors page and on their dashboard." />

    <div class="grid items-start gap-6 lg:grid-cols-[19rem_minmax(0,1fr)]">

        {{-- Identity --}}
        <aside class="lg:sticky lg:top-24">
            <section class="card overflow-hidden !p-0" x-data="{ preview: null, change: false }">
                <div class="h-24 bg-linear-to-br from-brand-600 to-brand-900"></div>
                <div class="-mt-14 px-6 pb-6 text-center">
                    <div class="relative mx-auto size-28">
                        <x-doctor-photo :doctor="$doctor" size="size-28" rounded="rounded-3xl" bg="bg-white" class="ring-4 ring-white" />
                        <img x-cloak x-show="preview" :src="preview" alt="Preview" class="absolute inset-0 size-28 rounded-3xl object-cover ring-4 ring-white">
                    </div>
                    <h2 class="!mb-0 !mt-4 text-xl font-extrabold text-slate-900">{{ $doctor->user->name }}</h2>
                    <p class="text-sm font-semibold text-brand-700">{{ $doctor->specialization }}</p>

                    <ul class="mt-5 space-y-3 text-left text-sm">
                        <li class="flex items-center gap-3"><span class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-brand-700"><x-icon name="envelope" class="size-4" /></span><span class="min-w-0 truncate text-slate-700">{{ $doctor->user->email }}</span></li>
                        <li class="flex items-center gap-3"><span class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-brand-700"><x-icon name="user" class="size-4" /></span><span class="text-slate-700">{{ $doctor->phone ?: 'No phone added' }}</span></li>
                    </ul>
                    @if ($doctor->bio)
                        <p class="mt-4 rounded-2xl bg-slate-50 p-3.5 text-left text-xs leading-relaxed text-slate-500">{{ $doctor->bio }}</p>
                    @endif

                    <button type="button" @click="change = !change" class="btn btn-outline mt-5 w-full" x-text="change ? 'Close photo options' : 'Change photo'">Change photo</button>

                    <div x-show="change" x-cloak x-transition class="text-left">
                        <form method="POST" action="{{ route('doctor.profile.photo.update') }}" enctype="multipart/form-data" class="mt-4">
                            @csrf
                            <input type="file" name="photo" required accept="image/png,image/jpeg,image/webp"
                                @change="preview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : null" class="field">
                            <div class="mt-2 text-xs text-slate-500">JPG, PNG or WebP, up to 2 MB, at least 200 x 200 pixels.</div>
                            <button type="submit" class="btn btn-primary mt-3 w-full">Save photo</button>
                        </form>

                        @if ($doctor->photo_path)
                            <form method="POST" action="{{ route('doctor.profile.photo.destroy') }}" class="mt-2">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger w-full" onclick="return confirm('Remove your photo?')">Remove photo</button>
                            </form>
                        @endif
                    </div>
                </div>
            </section>
        </aside>

        {{-- Editing --}}
        <div class="min-w-0">
            <div class="mb-5 inline-flex rounded-2xl bg-white p-1.5 shadow-card ring-1 ring-brand-100/70" role="tablist">
                @foreach ([['details', 'Profile details', 'user'], ['security', 'Password & security', 'shield']] as [$key, $text, $icon])
                    <button type="button" role="tab" @click="tab = '{{ $key }}'" :aria-selected="tab === '{{ $key }}'"
                        class="flex items-center gap-2 rounded-xl px-4 py-2 text-sm font-semibold transition duration-200"
                        :class="tab === '{{ $key }}' ? 'bg-brand-700 text-white shadow-md shadow-brand-700/25' : 'text-slate-600 hover:bg-brand-50'">
                        <x-icon name="{{ $icon }}" class="size-4" /> {{ $text }}
                    </button>
                @endforeach
            </div>

            <section class="card" x-show="tab === 'details'" x-transition.opacity>
                <form method="POST" action="{{ route('doctor.profile.update') }}" class="space-y-8">
                    @csrf
                    @method('PUT')

                    <div>
                        <h2 class="text-lg font-extrabold text-slate-900">Personal information</h2>
                        <p class="mb-4 text-sm text-slate-500">Your sign-in and contact details.</p>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="name" class="field-label">Full name</label>
                                <input id="name" type="text" name="name" value="{{ old('name', $doctor->user->name) }}" required class="field" @error('name') aria-invalid="true" @enderror>
                            </div>
                            <div>
                                <label for="email" class="field-label">Email address</label>
                                <input id="email" type="email" name="email" value="{{ old('email', $doctor->user->email) }}" required class="field" @error('email') aria-invalid="true" @enderror>
                            </div>
                            <div class="sm:col-span-2">
                                <label for="phone" class="field-label">Phone number</label>
                                <input id="phone" type="text" name="phone" value="{{ old('phone', $doctor->phone) }}" placeholder="09XX XXX XXXX" class="field" @error('phone') aria-invalid="true" @enderror>
                            </div>
                        </div>
                    </div>

                    <div class="border-t border-slate-100 pt-8">
                        <h2 class="text-lg font-extrabold text-slate-900">Professional information</h2>
                        <p class="mb-4 text-sm text-slate-500">What patients see when choosing a doctor.</p>
                        <div class="space-y-4">
                            <div>
                                <label for="spec" class="field-label">Specialization</label>
                                <input id="spec" type="text" value="{{ $doctor->specialization }}" disabled class="field">
                                <p class="field-hint">Set when your application was approved. Ask the admin to change it.</p>
                            </div>
                            <div>
                                <label for="bio" class="field-label">Short bio</label>
                                <textarea id="bio" name="bio" rows="4" maxlength="500" placeholder="Tell patients about your experience and approach" class="field resize-y" @error('bio') aria-invalid="true" @enderror>{{ old('bio', $doctor->bio) }}</textarea>
                                <p class="field-hint">Up to 500 characters.</p>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end border-t border-slate-100 pt-6">
                        <button type="submit" class="btn btn-primary btn-lg">Save changes</button>
                    </div>
                </form>
            </section>

            <section class="card" x-show="tab === 'security'" x-cloak x-transition.opacity>
                <h2 class="text-lg font-extrabold text-slate-900">Change password</h2>
                <p class="mb-5 text-sm text-slate-500">Use at least 8 characters.</p>

                @if ($errors->password->any())
                    <div class="mb-5 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-600">
                        @foreach ($errors->password->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('doctor.profile.password') }}" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label for="current_password" class="field-label">Current password</label>
                        <input id="current_password" type="password" name="current_password" required autocomplete="current-password" class="field">
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="new_password" class="field-label">New password</label>
                            <input id="new_password" type="password" name="password" required autocomplete="new-password" placeholder="At least 8 characters" class="field">
                        </div>
                        <div>
                            <label for="new_password_confirmation" class="field-label">Confirm new password</label>
                            <input id="new_password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="field">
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
