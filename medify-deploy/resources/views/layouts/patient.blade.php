@php
    $user = auth()->user();

    $links = [
        ['Dashboard', 'patient.dashboard', 'patient.dashboard', 'home'],
        ['Find Doctors', 'patient.doctors.index', 'patient.doctors.*', 'heart'],
        ['Book appointment', 'patient.appointments.create', 'patient.appointments.create', 'plus-circle'],
        ['My appointments', 'patient.appointments.index', 'patient.appointments.index', 'calendar'],
        ['My profile', 'patient.profile.edit', 'patient.profile.*', 'user'],
    ];
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Medify')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-cream font-sans text-slate-800 antialiased"
    x-data="{ open: false, collapsed: (() => { try { return localStorage.getItem('medify.sidebar') === '1' } catch (e) { return false } })() }">

    {{-- Mobile top bar --}}
    <header class="sticky top-0 z-30 flex items-center justify-between bg-cream/85 px-4 py-3 backdrop-blur-md lg:hidden">
        <a href="{{ route('patient.dashboard') }}" aria-label="Medify home">
            <x-logo :size="32" text-class="text-lg" />
        </a>
        <button type="button" @click="open = true" aria-label="Open menu"
            class="flex size-10 items-center justify-center rounded-xl bg-white text-slate-700 shadow-card ring-1 ring-brand-100/70 transition hover:bg-brand-50 active:scale-95">
            <x-icon name="menu" />
        </button>
    </header>

    <x-sidebar :nav="$links" portal="Patient portal" :home="route('patient.dashboard')" :user="$user">
        <div class="mb-2 rounded-2xl bg-white/10 p-4 ring-1 ring-white/10">
            <p class="text-sm font-semibold leading-snug text-white">Need a check-up? Pick a doctor and book in minutes.</p>
            <a href="{{ route('patient.doctors.index') }}"
                class="mt-3 inline-flex items-center gap-1.5 rounded-xl bg-white px-3.5 py-2 text-sm font-bold text-brand-800 transition hover:bg-brand-50 active:scale-95">
                View doctors <x-icon name="arrow-right" class="size-4" />
            </a>
        </div>
    </x-sidebar>

    {{-- Page content --}}
    <main class="transition-[padding] duration-300 ease-out" :class="collapsed ? 'lg:pl-28' : 'lg:pl-72'">
        <div class="animate-fade-up">
            @yield('content')
        </div>
        <footer class="py-6 text-center text-sm text-slate-400">
            &copy; {{ date('Y') }} Medify. All rights reserved.
        </footer>
    </main>

    <x-toasts />
    <x-confirm-modal />
</body>
</html>
