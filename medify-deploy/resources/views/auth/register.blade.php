@extends('layouts.guest')

@section('title', 'Register | Medify')

@section('card_width', 'max-w-xl')

@section('content')
    <h1 class="page-title">Create your account</h1>
    <p class="page-sub">Register as a patient to start booking appointments.</p>

    @if ($errors->any())
        <div class="mt-6 flex items-start gap-2.5 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-600">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}" class="mt-8 space-y-5"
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

        <div class="flex items-center gap-3 pt-2">
            <span class="flex size-7 shrink-0 items-center justify-center rounded-full bg-brand-700 text-xs font-bold text-white">1</span>
            <div><p class="text-sm font-extrabold text-slate-900">Your details</p></div>
            <span class="h-px flex-1 bg-slate-200"></span>
        </div>

        <div>
            <label for="name" class="field-label">Full name</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="Enter your full name"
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
            <div><p class="text-sm font-extrabold text-slate-900">Contact</p><p class="text-xs text-slate-500">Optional, but helps the clinic reach you.</p></div>
            <span class="h-px flex-1 bg-slate-200"></span>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="phone" class="field-label">Phone number</label>
                <input id="phone" type="text" name="phone" value="{{ old('phone') }}" placeholder="09XX XXX XXXX"
                    autocomplete="tel"
                    class="field" @error('phone') aria-invalid="true" @enderror>
            </div>
            <div>
                <label for="address" class="field-label">Address</label>
                <input id="address" type="text" name="address" value="{{ old('address') }}" placeholder="Town, Province"
                    autocomplete="street-address"
                    class="field" @error('address') aria-invalid="true" @enderror>
            </div>
        </div>

        <div class="flex items-center gap-3 pt-2">
            <span class="flex size-7 shrink-0 items-center justify-center rounded-full bg-brand-700 text-xs font-bold text-white">3</span>
            <div><p class="text-sm font-extrabold text-slate-900">Secure your account</p></div>
            <span class="h-px flex-1 bg-slate-200"></span>
        </div>

        <div>
            <label for="password" class="field-label">Password</label>
            <div class="relative">
                <input id="password" :type="show ? 'text' : 'password'" type="password" name="password" x-model="pw"
                    placeholder="At least 8 characters" required autocomplete="new-password"
                    class="field pr-16" @error('password') aria-invalid="true" @enderror>
                <button type="button" @click="show = !show" x-text="show ? 'Hide' : 'Show'"
                    class="absolute inset-y-0 right-4 text-xs font-bold text-slate-500 transition hover:text-brand-700">Show</button>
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
            <label for="password_confirmation" class="field-label">Confirm password</label>
            <input id="password_confirmation" :type="show ? 'text' : 'password'" type="password" name="password_confirmation"
                placeholder="Enter your password again" required autocomplete="new-password"
                class="field" @error('password_confirmation') aria-invalid="true" @enderror>
        </div>

        <button type="submit" :disabled="busy"
            class="btn btn-primary btn-lg w-full">
            <span x-show="!busy">Create account</span>
            <span x-show="busy" x-cloak>Creating account...</span>
        </button>
    </form>

    <p class="mt-8 text-center text-sm text-slate-500">
        Already have an account?
        <a href="{{ route('login') }}" class="font-bold text-brand-700 hover:underline">Log in</a>
    </p>
@endsection