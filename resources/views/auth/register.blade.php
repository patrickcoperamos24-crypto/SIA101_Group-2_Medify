@extends('layouts.app')

@section('title', 'Register | Medify')

@section('content')
<div class="flex items-center justify-center px-6 py-12">
    <div class="w-full max-w-lg">

        <div class="mb-8 text-center">
            <h1 class="text-3xl font-bold text-slate-900">Create your account</h1>
            <p class="mt-2 text-slate-500">Register as a patient to get started with Medify.</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">

            @if ($errors->any())
                <div class="mb-5 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">Full name</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="Enter your full name" required
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100">
                </div>

                <div>
                    <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">Email address</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" required
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100">
                </div>

                <div>
                    <label for="phone" class="mb-2 block text-sm font-semibold text-slate-700">Phone number</label>
                    <input id="phone" type="text" name="phone" value="{{ old('phone') }}" placeholder="Enter your phone number"
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100">
                </div>

                <div>
                    <label for="address" class="mb-2 block text-sm font-semibold text-slate-700">Address</label>
                    <input id="address" type="text" name="address" value="{{ old('address') }}" placeholder="Enter your address"
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100">
                </div>

                <div>
                    <label for="password" class="mb-2 block text-sm font-semibold text-slate-700">Password</label>
                    <input id="password" type="password" name="password" placeholder="At least 8 characters" required
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100">
                </div>

                <div>
                    <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-slate-700">Confirm password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" placeholder="Enter your password again" required
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100">
                </div>

                <button type="submit"
                    class="w-full rounded-xl bg-blue-700 px-4 py-3 font-semibold text-white transition hover:bg-blue-800">
                    Create account
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-slate-500">
                Already have an account?
                <a href="{{ route('login') }}" class="font-semibold text-blue-700 hover:underline">Log in</a>
            </p>
        </div>
    </div>
</div>
@endsection