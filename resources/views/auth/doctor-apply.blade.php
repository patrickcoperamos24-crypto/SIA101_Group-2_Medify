@extends('layouts.guest')

@section('title', 'Join as a doctor | Medify')

@section('content')
    <h1 class="text-3xl font-extrabold tracking-tight text-slate-900">Join as a doctor</h1>
    <p class="mt-2 text-slate-500">
        Submit your details and proof of license. An administrator reviews every application before an account is created.
    </p>

    @if ($errors->any())
        <div class="mt-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('doctor-application.store') }}" enctype="multipart/form-data"
        class="mt-8 space-y-4" x-data="{ busy: false }" @submit="busy = true">
        @csrf

        <div>
            <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">Full name</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="Dr. Juan Dela Cruz"
                required autocomplete="name"
                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 outline-none transition focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20">
        </div>

        <div>
            <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">Email address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com"
                required autocomplete="email"
                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 outline-none transition focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20">
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="specialization" class="mb-2 block text-sm font-semibold text-slate-700">Specialization</label>
                <input id="specialization" type="text" name="specialization" value="{{ old('specialization') }}"
                    placeholder="e.g. Pediatrics" required
                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 outline-none transition focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20">
            </div>
            <div>
                <label for="license_number" class="mb-2 block text-sm font-semibold text-slate-700">PRC license number</label>
                <input id="license_number" type="text" name="license_number" value="{{ old('license_number') }}"
                    placeholder="e.g. 0123456" required
                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 outline-none transition focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20">
            </div>
        </div>

        <div>
            <label for="license" class="mb-2 block text-sm font-semibold text-slate-700">Photo or scan of your license</label>
            <input id="license" type="file" name="license" required accept="image/png,image/jpeg,application/pdf"
                class="block w-full rounded-xl border border-slate-300 bg-white text-sm text-slate-600 file:mr-4 file:border-0 file:bg-blue-50 file:px-4 file:py-3 file:text-sm file:font-semibold file:text-blue-700 hover:file:bg-blue-100">
            <p class="mt-1 text-xs text-slate-500">JPG, PNG or PDF, up to 4 MB. Make sure your name and license number are readable.</p>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="password" class="mb-2 block text-sm font-semibold text-slate-700">Choose a password</label>
                <input id="password" type="password" name="password" placeholder="At least 8 characters" required
                    autocomplete="new-password"
                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 outline-none transition focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20">
            </div>
            <div>
                <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-slate-700">Confirm password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" placeholder="Enter it again" required
                    autocomplete="new-password"
                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 outline-none transition focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20">
            </div>
        </div>

        <label class="flex items-start gap-3 rounded-xl bg-blue-50 p-4 text-sm text-slate-600">
            <input type="checkbox" name="consent" value="1" required @checked(old('consent'))
                class="mt-0.5 size-4 shrink-0 rounded border-slate-300 accent-blue-700">
            <span>
                I agree that my license image is used only to verify my identity, and that only the clinic administrator can view it.
                If my application is rejected, the file is deleted.
            </span>
        </label>

        <button type="submit" :disabled="busy"
            class="w-full rounded-xl bg-blue-700 px-4 py-3 font-bold text-white shadow-lg shadow-blue-700/25 transition hover:-translate-y-0.5 hover:bg-blue-800 disabled:cursor-wait disabled:opacity-70">
            <span x-show="!busy">Submit application</span>
            <span x-show="busy" x-cloak>Submitting...</span>
        </button>
    </form>

    <p class="mt-8 text-center text-sm text-slate-500">
        Already have an account?
        <a href="{{ route('login') }}" class="font-bold text-blue-700 hover:underline">Log in</a>
    </p>
@endsection