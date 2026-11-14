@extends('layouts.doctor')
@section('title', 'My profile')
@section('content')
    <h1>My Profile</h1>
    <p>Your photo is shown to patients on the doctors page and on their dashboard.</p>

    <div class="my-6 max-w-xl rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200" x-data="{ preview: null }">
        <div class="flex items-center gap-5">
            <div class="relative size-28 shrink-0">
                <x-doctor-photo :doctor="$doctor" size="size-28" rounded="rounded-2xl" />
                <img x-cloak x-show="preview" :src="preview" alt="Preview"
                    class="absolute inset-0 size-28 rounded-2xl object-cover">
            </div>
            <div>
                <div class="text-lg font-extrabold text-slate-900">{{ $doctor->user->name }}</div>
                <div class="text-sm text-slate-500">{{ $doctor->specialization }}</div>
            </div>
        </div>

        <form method="POST" action="{{ route('doctor.profile.photo.update') }}" enctype="multipart/form-data" class="mt-6">
            @csrf
            <label class="block text-sm font-semibold text-slate-700">
                Choose a new photo
                <input type="file" name="photo" required accept="image/png,image/jpeg,image/webp"
                    @change="preview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : null">
            </label>
            <div class="mt-2 text-xs text-slate-500">JPG, PNG or WebP, up to 2 MB, at least 200 x 200 pixels. A square photo looks best.</div>
            <button type="submit" class="mt-4">Save photo</button>
        </form>

        @if ($doctor->photo_path)
            <form method="POST" action="{{ route('doctor.profile.photo.destroy') }}" class="mt-3">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('Remove your photo?')">Remove photo</button>
            </form>
        @endif
    </div>
@endsection