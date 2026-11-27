@php
    $user = auth()->user();

    $nav = $user->role === 'doctor'
        ? [
            ['Dashboard', 'doctor.dashboard', 'doctor.dashboard', 'home'],
            ['My schedule', 'doctor.schedule.index', 'doctor.schedule.*', 'clock'],
            ['Appointments', 'doctor.appointments.index', 'doctor.appointments.*', 'calendar'],
            ['My patients', 'doctor.patients.index', 'doctor.patients.*', 'users'],
            ['My profile', 'doctor.profile.edit', 'doctor.profile.*', 'user'],
        ]
        : [
            ['Dashboard', 'admin.dashboard', 'admin.dashboard', 'home'],
            ['Appointments', 'admin.appointments.index', 'admin.appointments.*', 'calendar'],
            ['Patients', 'admin.patients.index', 'admin.patients.*', 'users'],
            ['Doctors', 'admin.doctors.index', 'admin.doctors.*', 'heart'],
            ['Applications', 'admin.applications.index', 'admin.applications.*', 'document'],
            ['Services', 'admin.services.index', 'admin.services.*', 'sparkles'],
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
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-cream font-sans text-slate-800 antialiased"
    x-data="{ open: false, collapsed: (() => { try { return localStorage.getItem('medify.sidebar') === '1' } catch (e) { return false } })() }">

    <x-sidebar :nav="$nav" :portal="$portal" :home="$home" :user="$user"
        :badges="['admin.applications.index' => $pendingApplications]" />

    {{-- Page --}}
    <div class="transition-[padding] duration-300 ease-out" :class="collapsed ? 'lg:pl-28' : 'lg:pl-72'">

        {{-- Top bar --}}
        <header class="sticky top-0 z-30 flex items-center justify-between gap-3 bg-cream/80 px-4 py-3 backdrop-blur-md sm:px-8 lg:py-4">
            <div class="flex min-w-0 items-center gap-3">
                <button type="button" @click="open = true" aria-label="Open menu"
                    class="flex size-10 items-center justify-center rounded-xl bg-white text-slate-700 shadow-card ring-1 ring-brand-100/70 transition hover:bg-brand-50 active:scale-95 lg:hidden">
                    <x-icon name="menu" />
                </button>
                <a href="{{ $home }}" class="lg:hidden" aria-label="Medify home"><x-logo :size="30" text-class="text-lg" /></a>
                <div class="hidden min-w-0 lg:block">
                    <p class="truncate text-sm font-bold text-slate-900">@yield('title')</p>
                    <p class="text-xs text-slate-500">{{ now()->format('l, F j, Y') }}</p>
                </div>
            </div>

            {{-- User menu --}}
            <div class="relative" x-data="{ menu: false }" @keydown.escape.window="menu = false">
                <button type="button" @click="menu = !menu" :aria-expanded="menu"
                    class="flex items-center gap-2.5 rounded-2xl bg-white py-1.5 pl-1.5 pr-3 shadow-card ring-1 ring-brand-100/70 transition hover:bg-brand-50 active:scale-[.98]">
                    <span class="flex size-8 items-center justify-center rounded-xl bg-linear-to-br from-brand-500 to-brand-700 text-xs font-extrabold text-white">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                    <span class="hidden max-w-40 truncate text-sm font-semibold text-slate-800 sm:block">{{ $user->name }}</span>
                    <x-icon name="chevron-down" class="size-4 text-slate-400 transition duration-200" ::class="menu ? 'rotate-180' : ''" />
                </button>
                <div x-cloak x-show="menu" @click.outside="menu = false"
                    x-transition:enter="transition duration-150 ease-out" x-transition:enter-start="-translate-y-1 scale-95 opacity-0" x-transition:enter-end="translate-y-0 scale-100 opacity-100"
                    x-transition:leave="transition duration-100 ease-in" x-transition:leave-start="opacity-100" x-transition:leave-end="scale-95 opacity-0"
                    class="absolute right-0 mt-2 w-64 origin-top-right rounded-2xl bg-white p-2 shadow-lift ring-1 ring-brand-100">
                    <div class="px-3 py-2.5">
                        <p class="truncate text-sm font-bold text-slate-900">{{ $user->name }}</p>
                        <p class="truncate text-xs text-slate-500">{{ $user->email }}</p>
                    </div>
                    @if ($user->role === 'doctor')
                        <a href="{{ route('doctor.profile.edit') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-brand-50 hover:text-brand-800">
                            <x-icon name="user" class="size-4" /> My profile
                        </a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex w-full items-center gap-2.5 rounded-xl px-3 py-2.5 text-sm font-semibold text-rose-600 transition hover:bg-rose-50">
                            <x-icon name="logout" class="size-4" /> Log out
                        </button>
                    </form>
                </div>
            </div>
        </header>

        {{-- Page content --}}
        <main>
            <div class="panel-content animate-fade-up max-w-7xl px-4 pb-12 pt-2 sm:px-8">

                @if ($errors->any())
                    <div class="mb-6 flex items-start gap-3 rounded-2xl border border-rose-200 bg-rose-50 px-5 py-4 text-sm text-rose-600">
                        <x-icon name="warning" class="mt-0.5 size-5" />
                        <div>
                            <p class="!my-0 mb-1.5 font-bold !text-rose-600">Please check the following:</p>
                            <ul class="list-inside list-disc space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

    <x-toasts />
    <x-confirm-modal />
</body>
</html>
