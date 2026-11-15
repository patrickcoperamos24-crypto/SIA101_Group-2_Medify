@extends('layouts.guest')

@section('title', 'Application received | Medify')

@section('content')
    <div class="text-center">
        <span class="mx-auto flex size-16 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600">
            <svg class="size-8" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </span>
        <h1 class="mt-6 text-3xl font-extrabold tracking-tight text-slate-900">Application received</h1>
        <p class="mt-3 text-slate-500">
            Thank you. An administrator will review your license and details.
            @if (session('applied_email'))
                We will email <span class="font-semibold text-slate-700">{{ session('applied_email') }}</span> once a decision is made.
            @else
                You will receive an email once a decision is made.
            @endif
        </p>
        <p class="mt-3 text-sm text-slate-400">You can log in only after your application is approved.</p>
        <a href="{{ route('login') }}"
            class="mt-8 inline-flex rounded-xl bg-blue-700 px-6 py-3 font-bold text-white transition hover:bg-blue-800">
            Back to login
        </a>
    </div>
@endsection