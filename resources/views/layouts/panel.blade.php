@php
    $user = auth()->user();

    $nav = $user->role === 'doctor'
        ? [
            ['Dashboard', 'doctor.dashboard', 'doctor.dashboard', 'M2.25 12l8.954-8.955a1.126 1.126 0 011.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25'],
            ['Appointments', 'doctor.appointments.index', 'doctor.appointments.*', 'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5'],
            ['My schedule', 'doctor.schedule.index', 'doctor.schedule.*', 'M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z'], 
            ['My patients', 'doctor.patients.index', 'doctor.patients.*', 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
            ['My profile', 'doctor.profile.edit', 'doctor.profile.*', 'M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z'],
        ]
        : [
            ['Dashboard', 'admin.dashboard', 'admin.dashboard', 'M2.25 12l8.954-8.955a1.126 1.126 0 011.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25'],
            ['Appointments', 'admin.appointments.index', 'admin.appointments.*', 'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5'],
            ['Patients', 'admin.patients.index', 'admin.patients.*', 'M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z'],
            ['Doctors', 'admin.doctors.index', 'admin.doctors.*', 'M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z'],
            ['Applications', 'admin.applications.index', 'admin.applications.*', 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
            ['Services', 'admin.services.index', 'admin.services.*', 'M12 9v6m3-3H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z'],
        ];

    $portal = $user->role === 'doctor' ? 'Doctor portal' : 'Admin console';
    $home = $user->role === 'doctor' ? route('doctor.dashboard') : route('admin.dashboard');
    $pendingApplications = $user->role === 'admin' ? \App\Models\DoctorApplication::pending()->count() : 0;
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Medify</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#eef1f8] font-sans text-slate-800 antialiased">

    {{-- Mobile top bar --}}
    <header class="sticky top-0 z-30 flex items-center justify-between border-b border-slate-200 bg-white px-4 py-3 lg:hidden">
        <a href="{{ $home }}" aria-label="Medify home">
            <x-logo :size="32" text-class="text-lg" />
        </a>

        <button type="button" onclick="document.getElementById('sidebar').classList.toggle('-translate-x-full')"
            class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm font-semibold text-slate-700" aria-label="Open menu">
            Menu
        </button>
    </header>

    {{-- Sidebar --}}
    <aside id="sidebar"
        class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col bg-white shadow-xl transition-transform duration-300 lg:inset-y-4 lg:left-4 lg:w-60 lg:translate-x-0 lg:rounded-3xl lg:shadow-sm">
        <a href="{{ $home }}" class="flex items-center gap-3 px-6 py-6">
            <x-logo :text="false" />
            <span>
                <span class="block text-xl font-bold leading-tight tracking-tight text-slate-900">Medify</span>
                <span class="block text-xs text-slate-500">{{ $portal }}</span>
            </span>
        </a>

        <nav class="flex-1 space-y-1 px-3">
            @foreach ($nav as [$label, $route, $pattern, $icon])
                @php $active = request()->routeIs($pattern); @endphp
                <a href="{{ route($route) }}"
                    @class([
                        'flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-semibold transition',
                        'bg-blue-50 text-blue-700' => $active,
                        'text-slate-600 hover:bg-slate-100 hover:text-slate-900' => ! $active,
                    ])
                    @if ($active) aria-current="page" @endif>
                    <svg class="size-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}" />
                    </svg>
                    {{ $label }}
                    @if ($route === 'admin.applications.index' && $pendingApplications > 0)
                        <span class="ml-auto rounded-full bg-amber-100 px-2 py-0.5 text-xs font-bold text-amber-700">{{ $pendingApplications }}</span>
                    @endif
                </a>
            @endforeach
        </nav>

        <div class="border-t border-slate-200 p-4">
            <div class="mb-3 flex items-center gap-3">
                <span class="flex size-9 items-center justify-center rounded-full bg-slate-200 text-sm font-bold text-slate-700">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </span>
                <div class="min-w-0">
                    <p class="truncate text-sm font-semibold text-slate-900">{{ $user->name }}</p>
                    <p class="truncate text-xs text-slate-500">{{ $user->email }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">
                    Log out
                </button>
            </form>
        </div>
    </aside>

    {{-- Page content --}}
    <main class="lg:pl-72">
        <div class="panel-content animate-fade-up max-w-7xl overflow-x-auto px-5 py-8 sm:px-8">

            @if (session('success'))
                <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-5 py-3 text-sm font-medium text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-5 py-3 text-sm font-medium text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
                    <p class="!my-0 mb-2 font-semibold !text-red-700">Please check the following:</p>
                    <ul class="list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

</body>
</html>