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
<body class="bg-white font-sans text-slate-800 antialiased">
<div class="grid min-h-screen lg:grid-cols-2">

    {{-- Form side --}}
    <div class="flex flex-col px-6 py-8 sm:px-12 lg:px-16">
        <a href="{{ route('login') }}" aria-label="Medify home" class="w-fit">
            <x-logo />
        </a>

        <div class="flex flex-1 items-center justify-center py-10">
            <div class="animate-fade-up w-full max-w-md">
                @yield('content')
            </div>
        </div>

        <p class="text-center text-xs text-slate-400">&copy; {{ date('Y') }} Medify. All rights reserved.</p>
    </div>

    {{-- Showcase side --}}
    <div class="relative hidden overflow-hidden bg-linear-to-br from-blue-600 via-blue-700 to-blue-900 lg:flex lg:items-center lg:justify-center" aria-hidden="true">
        <div class="animate-float absolute -right-24 -top-24 size-80 rounded-full bg-white/10"></div>
        <div class="animate-float absolute -bottom-32 -left-20 size-96 rounded-full bg-white/5" style="animation-delay: -3s"></div>

        <div class="relative z-10 w-full max-w-lg px-12 text-white">
            <h2 class="animate-fade-up text-4xl font-extrabold leading-tight tracking-tight">Care that fits your schedule.</h2>
            <p class="animate-fade-up mt-4 text-lg text-blue-100" style="animation-delay: 120ms">
                Book a clinic visit online, follow its status, and get updates by email.
            </p>

            <div class="relative mt-10 h-72">
                <div class="animate-fade-up absolute left-0 top-0" style="animation-delay: 250ms">
                    <div class="animate-float w-64 rounded-2xl bg-white p-4 text-slate-800 shadow-2xl">
                        <div class="flex items-center gap-3">
                            <span class="size-11 shrink-0 overflow-hidden rounded-full bg-blue-50">
                                <x-doctor-avatar :seed="2" class="h-full w-full" />
                            </span>
                            <div class="min-w-0">
                                <div class="truncate text-sm font-extrabold">Dr. Maria Santos</div>
                                <div class="text-xs text-slate-500">General Medicine</div>
                            </div>
                        </div>
                        <div class="mt-3 flex items-center justify-between">
                            <span class="text-xs font-semibold text-slate-500">Tomorrow, 10:00 AM</span>
                            <x-status-badge status="approved" />
                        </div>
                    </div>
                </div>

                <div class="animate-fade-up absolute right-0 top-24" style="animation-delay: 400ms">
                    <div class="animate-float flex w-60 items-center gap-3 rounded-2xl bg-emerald-50 p-4 text-emerald-800 shadow-2xl" style="animation-delay: -2s">
                        <svg class="size-8 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <div>
                            <div class="text-sm font-extrabold">Appointment approved</div>
                            <div class="text-xs opacity-80">Confirmation sent by email</div>
                        </div>
                    </div>
                </div>

                <div class="animate-fade-up absolute bottom-0 left-10" style="animation-delay: 550ms">
                    <div class="animate-float flex w-56 items-center gap-3 rounded-2xl bg-amber-50 p-4 text-amber-800 shadow-2xl" style="animation-delay: -4s">
                        <svg class="size-8 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <div>
                            <div class="text-sm font-extrabold">Pick a free slot</div>
                            <div class="text-xs opacity-80">30-minute time slots</div>
                        </div>
                    </div>
                </div>
            </div>

            <ul class="mt-12 space-y-3 text-sm font-semibold text-blue-50">
                <li class="flex items-center gap-3"><span class="size-1.5 rounded-full bg-white"></span> Choose your doctor and an open time slot</li>
                <li class="flex items-center gap-3"><span class="size-1.5 rounded-full bg-white"></span> Get email updates on every request</li>
                <li class="flex items-center gap-3"><span class="size-1.5 rounded-full bg-white"></span> Cancel online whenever your plans change</li>
            </ul>
        </div>
    </div>
</div>
</body>
</html>