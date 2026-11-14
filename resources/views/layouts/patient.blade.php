@php
    $user = auth()->user();

    $links = [
        ['Dashboard', 'patient.dashboard', 'patient.dashboard', 'M2.25 12l8.954-8.955a1.126 1.126 0 011.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25'],
        ['Doctors', 'patient.doctors.index', 'patient.doctors.*', 'M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z'],
        ['Book appointment', 'patient.appointments.create', 'patient.appointments.create', 'M12 9v6m3-3H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z'],
        ['My appointments', 'patient.appointments.index', 'patient.appointments.index', 'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5'],
    ];
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Medify')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#eef1f8] font-sans text-slate-800 antialiased" x-data="{ open: false }">

    {{-- Mobile top bar --}}
    <header class="sticky top-0 z-30 flex items-center justify-between bg-white/90 px-4 py-3 shadow-sm backdrop-blur lg:hidden">
        <a href="{{ route('patient.dashboard') }}" class="flex items-center gap-2 text-lg font-extrabold text-slate-900">
            <span class="flex size-8 items-center justify-center rounded-lg bg-blue-700 text-white">M</span>
            Medify
        </a>
        <button type="button" @click="open = !open" aria-label="Toggle menu"
            class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm font-semibold text-slate-700">
            Menu
        </button>
    </header>

    <div x-cloak x-show="open" x-transition.opacity @click="open = false"
        class="fixed inset-0 z-30 bg-slate-900/40 lg:hidden"></div>

    {{-- Sidebar --}}
    <aside :class="open ? 'translate-x-0' : '-translate-x-full'"
        class="fixed inset-y-0 left-0 z-40 flex w-64 flex-col gap-6 overflow-y-auto bg-white p-5 shadow-xl transition-transform duration-300 lg:inset-y-4 lg:left-4 lg:w-60 lg:translate-x-0 lg:rounded-3xl lg:shadow-sm">

        <a href="{{ route('patient.dashboard') }}" class="flex items-center gap-2.5 px-1">
            <span class="flex size-10 items-center justify-center rounded-xl bg-blue-700 text-xl font-extrabold text-white">M</span>
            <span class="text-2xl font-extrabold tracking-tight text-slate-900">Medify<span class="text-blue-700">.</span></span>
        </a>

        <a href="{{ route('patient.appointments.create') }}"
            class="group flex items-center justify-between rounded-2xl bg-blue-50 px-4 py-3 text-sm font-bold leading-tight text-slate-900 transition hover:bg-blue-100">
            <span>Book<br>appointment</span>
            <span class="flex size-9 items-center justify-center rounded-full bg-blue-700 text-xl text-white transition group-hover:rotate-90">+</span>
        </a>

        <nav class="space-y-1" aria-label="Main">
            @foreach ($links as [$label, $route, $pattern, $icon])
                @php $active = request()->routeIs($pattern); @endphp
                <a href="{{ route($route) }}" @click="open = false"
                    @class([
                        'flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition',
                        'bg-blue-50 text-blue-700' => $active,
                        'text-slate-500 hover:bg-slate-100 hover:text-slate-900' => ! $active,
                    ])
                    @if ($active) aria-current="page" @endif>
                    <svg class="size-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}" />
                    </svg>
                    {{ $label }}
                </a>
            @endforeach
        </nav>

        <div class="mt-auto space-y-4">
            <div class="rounded-2xl bg-blue-700 p-4 text-white shadow-lg shadow-blue-700/25">
                <p class="text-sm font-semibold leading-snug">Need a check-up? Pick a doctor and book in minutes.</p>
                <a href="{{ route('patient.doctors.index') }}"
                    class="mt-3 inline-flex rounded-xl bg-white px-4 py-2 text-sm font-bold text-blue-700 transition hover:bg-blue-50">
                    View doctors
                </a>
            </div>

            <div class="flex items-center gap-3 px-1">
                <span class="flex size-10 shrink-0 items-center justify-center rounded-full bg-blue-100 text-sm font-bold text-blue-700">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </span>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-bold text-slate-900">{{ $user->name }}</p>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-xs font-semibold text-slate-500 transition hover:text-red-600">Log out</button>
                    </form>
                </div>
            </div>
        </div>
    </aside>

    {{-- Page content --}}
    <main class="lg:pl-72">
        <div class="animate-fade-up">
            @yield('content')
        </div>
        <footer class="py-6 text-center text-sm text-slate-400">
            &copy; {{ date('Y') }} Medify. All rights reserved.
        </footer>
    </main>

</body>
</html>