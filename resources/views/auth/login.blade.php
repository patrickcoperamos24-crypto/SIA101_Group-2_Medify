@extends('layouts.guest')

@section('title', 'Log in | Medify')

@section('content')
    <h1 class="page-title">Welcome back</h1>
    <p class="page-sub">Log in to manage your appointments.</p>

    @if ($errors->any())
        <div class="mt-6 flex items-start gap-2.5 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-600">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-5"
        x-data="{ show: false, busy: false }" @submit="busy = true">
        @csrf

        <div>
            <label for="email" class="field-label">Email address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com"
                required autofocus autocomplete="email"
                class="field" @error('email') aria-invalid="true" @enderror>
        </div>

        <div>
            <label for="password" class="field-label">Password</label>
            <div class="relative">
                <input id="password" :type="show ? 'text' : 'password'" type="password" name="password"
                    placeholder="Enter your password" required autocomplete="current-password"
                    class="field pr-16" @error('password') aria-invalid="true" @enderror>
                <button type="button" @click="show = !show" x-text="show ? 'Hide' : 'Show'"
                    class="absolute inset-y-0 right-4 text-xs font-bold text-slate-500 transition hover:text-brand-700">Show</button>
            </div>
        </div>

        <label class="flex items-center gap-2 text-sm text-slate-600">
            <input type="checkbox" name="remember" class="size-4 rounded border-slate-300 accent-brand-700">
            Remember me
        </label>

        <button type="submit" :disabled="busy"
            class="btn btn-primary btn-lg w-full">
            <span x-show="!busy">Log in</span>
            <span x-show="busy" x-cloak>Logging in...</span>
        </button>
    </form>

    <p class="mt-8 text-center text-sm text-slate-500">
        Don't have an account?
        <a href="{{ route('register') }}" class="font-bold text-brand-700 hover:underline">Create an account</a>
    </p>

    <p class="mt-3 text-center text-sm text-slate-500">
        Are you a doctor?
        <a href="{{ route('doctor-application.create') }}" class="font-bold text-brand-700 hover:underline">Apply to join</a>
    </p>
@endsection