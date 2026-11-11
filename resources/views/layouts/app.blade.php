@php
    $isPatient = auth()->check() && auth()->user()->role === 'patient';

    $links = [
        ['Dashboard', 'patient.dashboard', 'patient.dashboard'],
        ['Doctors', 'patient.doctors.index', 'patient.doctors.*'],
        ['Book appointment', 'patient.appointments.create', 'patient.appointments.create'],
        ['My appointments', 'patient.appointments.index', 'patient.appointments.index'],
    ];

    $linkClass = fn ($active) => $active
        ? 'bg-blue-50 text-blue-700'
        : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900';
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Medify')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-800 antialiased">

    <header class="sticky top-0 z-30 border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-6 py-3">
            <a href="{{ $isPatient ? route('patient.dashboard') : route('login') }}" class="flex items-center gap-2">
                <span class="flex size-10 items-center justify-center rounded-xl bg-blue-700 text-xl font-bold text-white">M</span>
                <span class="text-2xl font-bold tracking-tight text-slate-900">
                    Medify<span class="text-blue-700">.</span>
                </span>
            </a>

            @if ($isPatient)
                <nav class="hidden items-center gap-1 md:flex" aria-label="Main">
                    @foreach ($links as [$label, $route, $pattern])
                        <a href="{{ route($route) }}"
                            class="whitespace-nowrap rounded-lg px-3 py-2 text-sm font-semibold transition {{ $linkClass(request()->routeIs($pattern)) }}">
                            {{ $label }}
                        </a>
                    @endforeach
                </nav>

                <div class="flex items-center gap-3">
                    <span class="hidden text-sm font-medium text-slate-600 sm:block">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">
                            Log out
                        </button>
                    </form>
                </div>
            @else
                <div class="flex items-center gap-2">
                    <a href="{{ route('login') }}"
                        class="rounded-lg px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">
                        Log in
                    </a>
                    <a href="{{ route('register') }}"
                        class="rounded-lg bg-blue-700 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800">
                        Create account
                    </a>
                </div>
            @endif
        </div>

        @if ($isPatient)
            <nav class="flex gap-1 overflow-x-auto border-t border-slate-100 px-4 py-2 md:hidden" aria-label="Main">
                @foreach ($links as [$label, $route, $pattern])
                    <a href="{{ route($route) }}"
                        class="whitespace-nowrap rounded-lg px-3 py-2 text-sm font-semibold transition {{ $linkClass(request()->routeIs($pattern)) }}">
                        {{ $label }}
                    </a>
                @endforeach
            </nav>
        @endif
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="py-6 text-center text-sm text-slate-400">
        &copy; {{ date('Y') }} Medify. All rights reserved.
    </footer>

</body>
</html>