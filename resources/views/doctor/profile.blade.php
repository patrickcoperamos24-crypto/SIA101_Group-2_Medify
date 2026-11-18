@extends('layouts.doctor')
@section('title', 'My profile')
@section('content')
    <h1>My Profile</h1>
    <p>Patients see your photo, name, specialization and short bio on the doctors page and on their dashboard.</p>

    <div class="mt-6 grid gap-6 lg:grid-cols-[18rem_minmax(0,1fr)]">

        {{-- Photo --}}
        <div class="h-fit rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200" x-data="{ preview: null }">
            <div class="mb-4 text-center font-extrabold text-slate-900">Profile photo</div>
            <div class="relative mx-auto size-40">
                <x-doctor-photo :doctor="$doctor" size="size-40" rounded="rounded-3xl" />
                <img x-cloak x-show="preview" :src="preview" alt="Preview"
                    class="absolute inset-0 size-40 rounded-3xl object-cover">
            </div>

            <form method="POST" action="{{ route('doctor.profile.photo.update') }}" enctype="multipart/form-data" class="mt-5">
                @csrf
                <input type="file" name="photo" required accept="image/png,image/jpeg,image/webp"
                    @change="preview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : null">
                <div class="mt-2 text-xs text-slate-500">JPG, PNG or WebP, up to 2 MB, at least 200 x 200 pixels.</div>
                <button type="submit" class="mt-3 w-full">Save photo</button>
            </form>

            @if ($doctor->photo_path)
                <form method="POST" action="{{ route('doctor.profile.photo.destroy') }}" class="mt-2">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full" onclick="return confirm('Remove your photo?')">Remove photo</button>
                </form>
            @endif
        </div>

        <div class="space-y-6">

            {{-- Personal information --}}
            <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                <div class="mb-4 text-lg font-extrabold text-slate-900">Personal information</div>
                <form method="POST" action="{{ route('doctor.profile.update') }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div class="grid gap-4 sm:grid-cols-2">
                        <label>Full name
                            <input type="text" name="name" value="{{ old('name', $doctor->user->name) }}" required class="max-w-none">
                        </label>
                        <label>Email address
                            <input type="email" name="email" value="{{ old('email', $doctor->user->email) }}" required class="max-w-none">
                        </label>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <label>Phone number
                            <input type="text" name="phone" value="{{ old('phone', $doctor->phone) }}" placeholder="09XX XXX XXXX" class="max-w-none">
                        </label>
                        <label>Specialization
                            <input type="text" value="{{ $doctor->specialization }}" disabled class="max-w-none bg-slate-50">
                            <span class="mt-1 block text-xs font-normal text-slate-500">Set when your application was approved. Ask the admin to change it.</span>
                        </label>
                    </div>

                    <label>Short bio
                        <textarea name="bio" rows="4" maxlength="500" placeholder="Tell patients about your experience and approach" class="max-w-none">{{ old('bio', $doctor->bio) }}</textarea>
                    </label>

                    <button type="submit">Save changes</button>
                </form>
            </div>

            {{-- Password --}}
            <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                <div class="mb-4 text-lg font-extrabold text-slate-900">Change password</div>

                @if ($errors->password->any())
                    <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                        @foreach ($errors->password->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('doctor.profile.password') }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <label>Current password
                        <input type="password" name="current_password" required autocomplete="current-password" class="max-w-none">
                    </label>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <label>New password
                            <input type="password" name="password" required autocomplete="new-password" placeholder="At least 8 characters" class="max-w-none">
                        </label>
                        <label>Confirm new password
                            <input type="password" name="password_confirmation" required autocomplete="new-password" class="max-w-none">
                        </label>
                    </div>

                    <button type="submit">Update password</button>
                </form>
            </div>
        </div>
    </div>
@endsection