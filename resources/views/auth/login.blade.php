@extends('layouts.guest')

@section('title', 'Log in | Medify')

@section('content')
    <h1 class="text-3xl font-extrabold tracking-tight text-slate-900">Welcome back</h1>
    <p class="mt-2 text-slate-500">Log in to manage your appointments.</p>

    @if ($errors->any())
        <div class="mt-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-5"
        x-data="{ show: false, busy: false }" @submit="busy = true">
        @csrf

        <div>
            <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">Email address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com"
                required autofocus autocomplete="email"
                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 outline-none transition focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20">
        </div>

        <div>
            <label for="password" class="mb-2 block text-sm font-semibold text-slate-700">Password</label>
            <div class="relative">
                <input id="password" :type="show ? 'text' : 'password'" type="password" name="password"
                    placeholder="Enter your password" required autocomplete="current-password"
                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 pr-16 outline-none transition focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20">
                <button type="button" @click="show = !show" x-text="show ? 'Hide' : 'Show'"
                    class="absolute inset-y-0 right-4 text-xs font-bold text-slate-500 transition hover:text-blue-700">Show</button>
            </div>
        </div>

        <label class="flex items-center gap-2 text-sm text-slate-600">
            <input type="checkbox" name="remember" class="size-4 rounded border-slate-300 accent-blue-700">
            Remember me
        </label>

        <button type="submit" :disabled="busy"
            class="w-full rounded-xl bg-blue-700 px-4 py-3 font-bold text-white shadow-lg shadow-blue-700/25 transition hover:-translate-y-0.5 hover:bg-blue-800 disabled:cursor-wait disabled:opacity-70">
            <span x-show="!busy">Log in</span>
            <span x-show="busy" x-cloak>Logging in...</span>
        </button>
    </form>

    <p class="mt-8 text-center text-sm text-slate-500">
        Don't have an account?
        <a href="{{ route('register') }}" class="font-bold text-blue-700 hover:underline">Create an account</a>
    </p>

        <p class="mt-3 text-center text-sm text-slate-500">
        Are you a doctor?
        <a href="{{ route('doctor-application.create') }}" class="font-bold text-blue-700 hover:underline">Apply to join</a>
    </p>
@endsection