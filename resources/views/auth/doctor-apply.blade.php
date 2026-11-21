@extends('layouts.guest')

@section('title', 'Join as a doctor | Medify')

@section('card_width', 'max-w-xl')

@section('content')
    <h1 class="page-title">Join as a doctor</h1>
    <p class="page-sub">
        Submit your details and proof of license. An administrator reviews every application before an account is created.
    </p>

    @if ($errors->any())
        <div class="mt-6 flex items-start gap-2.5 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-600">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('doctor-application.store') }}" enctype="multipart/form-data"
        class="mt-8 space-y-5" x-data="{ busy: false }" @submit="busy = true">
        @csrf

        <div class="flex items-center gap-3 pt-2">
            <span class="flex size-7 shrink-0 items-center justify-center rounded-full bg-brand-700 text-xs font-bold text-white">1</span>
            <div><p class="text-sm font-extrabold text-slate-900">Personal details</p></div>
            <span class="h-px flex-1 bg-slate-200"></span>
        </div>

        <div>
            <label for="name" class="field-label">Full name</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="Dr. Juan Dela Cruz"
                required autocomplete="name"
                class="field" @error('name') aria-invalid="true" @enderror>
        </div>

        <div>
            <label for="email" class="field-label">Email address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com"
                required autocomplete="email"
                class="field" @error('email') aria-invalid="true" @enderror>
        </div>

        <div class="flex items-center gap-3 pt-2">
            <span class="flex size-7 shrink-0 items-center justify-center rounded-full bg-brand-700 text-xs font-bold text-white">2</span>
            <div><p class="text-sm font-extrabold text-slate-900">Professional details</p><p class="text-xs text-slate-500">Your license is checked before an account is created.</p></div>
            <span class="h-px flex-1 bg-slate-200"></span>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="specialization" class="field-label">Specialization</label>
                <input id="specialization" type="text" name="specialization" value="{{ old('specialization') }}"
                    placeholder="e.g. Pediatrics" required
                    class="field" @error('specialization') aria-invalid="true" @enderror>
            </div>
            <div>
                <label for="license_number" class="field-label">PRC license number</label>
                <input id="license_number" type="text" name="license_number" value="{{ old('license_number') }}"
                    placeholder="e.g. 0123456" required
                    class="field" @error('license_number') aria-invalid="true" @enderror>
            </div>
        </div>

        <div>
            <label for="license" class="field-label">Photo or scan of your license</label>
            <input id="license" type="file" name="license" required accept="image/png,image/jpeg,application/pdf"
                class="field" @error('license') aria-invalid="true" @enderror>
            <p class="mt-1 text-xs text-slate-500">JPG, PNG or PDF, up to 4 MB. Make sure your name and license number are readable.</p>
        </div>

        <div class="flex items-center gap-3 pt-2">
            <span class="flex size-7 shrink-0 items-center justify-center rounded-full bg-brand-700 text-xs font-bold text-white">3</span>
            <div><p class="text-sm font-extrabold text-slate-900">Account security</p></div>
            <span class="h-px flex-1 bg-slate-200"></span>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="password" class="field-label">Choose a password</label>
                <input id="password" type="password" name="password" placeholder="At least 8 characters" required
                    autocomplete="new-password"
                    class="field" @error('password') aria-invalid="true" @enderror>
            </div>
            <div>
                <label for="password_confirmation" class="field-label">Confirm password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" placeholder="Enter it again" required
                    autocomplete="new-password"
                    class="field" @error('password_confirmation') aria-invalid="true" @enderror>
            </div>
        </div>

        <div class="flex items-center gap-3 pt-2">
            <span class="flex size-7 shrink-0 items-center justify-center rounded-full bg-brand-700 text-xs font-bold text-white">4</span>
            <div><p class="text-sm font-extrabold text-slate-900">Consent</p></div>
            <span class="h-px flex-1 bg-slate-200"></span>
        </div>

        <label class="flex items-start gap-3 rounded-2xl bg-brand-50 p-4 text-sm text-slate-600 ring-1 ring-brand-100">
            <input type="checkbox" name="consent" value="1" required @checked(old('consent'))
                class="mt-0.5 size-4 shrink-0 rounded border-slate-300 accent-brand-700">
            <span>
                I agree that my license image is used only to verify my identity, and that only the clinic administrator can view it.
                If my application is rejected, the file is deleted.
            </span>
        </label>

        <button type="submit" :disabled="busy"
            class="btn btn-primary btn-lg w-full">
            <span x-show="!busy">Submit application</span>
            <span x-show="busy" x-cloak>Submitting...</span>
        </button>
    </form>

    <p class="mt-8 text-center text-sm text-slate-500">
        Already have an account?
        <a href="{{ route('login') }}" class="font-bold text-brand-700 hover:underline">Log in</a>
    </p>
@endsection