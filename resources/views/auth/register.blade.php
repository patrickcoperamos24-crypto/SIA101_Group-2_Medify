@extends('layouts.guest')

@section('title', 'Register | Medify')

@section('content')
    <h1 class="text-3xl font-extrabold tracking-tight text-slate-900">Create your account</h1>
    <p class="mt-2 text-slate-500">Register as a patient to start booking appointments.</p>

    @if ($errors->any())
        <div class="mt-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}" class="mt-8 space-y-4"
        x-data="{
            show: false,
            busy: false,
            pw: '',
            get score() {
                return (this.pw.length >= 8) + /[A-Z]/.test(this.pw) + /[0-9]/.test(this.pw) + /[^A-Za-z0-9]/.test(this.pw);
            },
            get label() {
                return ['', 'Weak', 'Okay', 'Good', 'Strong'][this.score];
            }
        }"
        @submit="busy = true">
        @csrf

        <div>
            <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">Full name</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="Enter your full name"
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
                <label for="phone" class="mb-2 block text-sm font-semibold text-slate-700">Phone number</label>
                <input id="phone" type="text" name="phone" value="{{ old('phone') }}" placeholder="09XX XXX XXXX"
                    autocomplete="tel"
                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 outline-none transition focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20">
            </div>
            <div>
                <label for="address" class="mb-2 block text-sm font-semibold text-slate-700">Address</label>
                <input id="address" type="text" name="address" value="{{ old('address') }}" placeholder="Town, Province"
                    autocomplete="street-address"
                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 outline-none transition focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20">
            </div>
        </div>

        <div>
            <label for="password" class="mb-2 block text-sm font-semibold text-slate-700">Password</label>
            <div class="relative">
                <input id="password" :type="show ? 'text' : 'password'" type="password" name="password" x-model="pw"
                    placeholder="At least 8 characters" required autocomplete="new-password"
                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 pr-16 outline-none transition focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20">
                <button type="button" @click="show = !show" x-text="show ? 'Hide' : 'Show'"
                    class="absolute inset-y-0 right-4 text-xs font-bold text-slate-500 transition hover:text-blue-700">Show</button>
            </div>
            <div x-show="pw.length" x-cloak class="mt-2 flex items-center gap-3">
                <div class="flex flex-1 gap-1">
                    <template x-for="n in 4" :key="n">
                        <span class="h-1.5 flex-1 rounded-full transition-colors duration-300"
                            :class="n <= score
                                ? (score <= 1 ? 'bg-red-400' : score === 2 ? 'bg-amber-400' : 'bg-emerald-500')
                                : 'bg-slate-200'"></span>
                    </template>
                </div>
                <span class="w-12 text-xs font-semibold text-slate-500" x-text="label"></span>
            </div>
        </div>

        <div>
            <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-slate-700">Confirm password</label>
            <input id="password_confirmation" :type="show ? 'text' : 'password'" type="password" name="password_confirmation"
                placeholder="Enter your password again" required autocomplete="new-password"
                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 outline-none transition focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20">
        </div>

        <button type="submit" :disabled="busy"
            class="w-full rounded-xl bg-blue-700 px-4 py-3 font-bold text-white shadow-lg shadow-blue-700/25 transition hover:-translate-y-0.5 hover:bg-blue-800 disabled:cursor-wait disabled:opacity-70">
            <span x-show="!busy">Create account</span>
            <span x-show="busy" x-cloak>Creating account...</span>
        </button>
    </form>

    <p class="mt-8 text-center text-sm text-slate-500">
        Already have an account?
        <a href="{{ route('login') }}" class="font-bold text-blue-700 hover:underline">Log in</a>
    </p>
@endsection