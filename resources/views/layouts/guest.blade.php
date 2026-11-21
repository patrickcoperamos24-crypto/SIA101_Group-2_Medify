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
<body class="bg-cream font-sans text-slate-800 antialiased">
<div class="grid min-h-screen lg:grid-cols-[minmax(0,1fr)_minmax(0,1.05fr)]">

    {{-- Showcase side --}}
    <div class="relative hidden overflow-hidden bg-linear-to-br from-brand-800 via-brand-900 to-brand-950 lg:sticky lg:top-0 lg:flex lg:h-screen lg:flex-col lg:justify-between lg:p-12" aria-hidden="true">
        <div class="animate-float absolute -right-24 -top-24 size-96 rounded-full bg-brand-500/25 blur-3xl"></div>
        <div class="animate-float absolute -bottom-32 -left-20 size-[28rem] rounded-full bg-brand-600/25 blur-3xl" style="animation-delay: -3s"></div>
        <svg class="absolute inset-x-0 bottom-0 w-full text-white/5" viewBox="0 0 600 120" fill="none" stroke="currentColor" stroke-width="2"><path d="M0 70h140l25-45 40 90 35-70 25 25h335" /></svg>

        <x-logo :dark="true" class="relative" />

        <div class="relative text-white">
            <h2 class="animate-fade-up text-4xl font-extrabold leading-tight tracking-tight xl:text-5xl">Better care.<br>A healthier tomorrow.</h2>
            <p class="animate-fade-up mt-4 max-w-md text-lg text-brand-200" style="animation-delay: 120ms">
                Book a clinic visit online, follow its status, and get updates by email.
            </p>

            <div class="relative mt-10 h-64 max-w-md">
                <div class="animate-fade-up absolute left-0 top-0" style="animation-delay: 250ms">
                    <div class="animate-float w-64 rounded-3xl bg-white p-4 text-slate-800 shadow-2xl">
                        <div class="flex items-center gap-3">
                            <span class="size-11 shrink-0 overflow-hidden rounded-full bg-brand-50">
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

                <div class="animate-fade-up absolute right-0 top-20" style="animation-delay: 400ms">
                    <div class="animate-float flex w-60 items-center gap-3 rounded-3xl bg-green-50 p-4 text-green-800 shadow-2xl" style="animation-delay: -2s">
                        <x-icon name="check-circle" class="size-8" />
                        <div>
                            <div class="text-sm font-extrabold">Appointment approved</div>
                            <div class="text-xs opacity-80">Confirmation sent by email</div>
                        </div>
                    </div>
                </div>

                <div class="animate-fade-up absolute bottom-0 left-10" style="animation-delay: 550ms">
                    <div class="animate-float flex w-56 items-center gap-3 rounded-3xl bg-amber-50 p-4 text-amber-800 shadow-2xl" style="animation-delay: -4s">
                        <x-icon name="clock" class="size-8" />
                        <div>
                            <div class="text-sm font-extrabold">Pick a free slot</div>
                            <div class="text-xs opacity-80">30-minute time slots</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <ul class="relative space-y-2.5 text-sm font-semibold text-brand-100">
            <li class="flex items-center gap-3"><span class="size-1.5 rounded-full bg-brand-300"></span> Choose your doctor and an open time slot</li>
            <li class="flex items-center gap-3"><span class="size-1.5 rounded-full bg-brand-300"></span> Get email updates on every request</li>
            <li class="flex items-center gap-3"><span class="size-1.5 rounded-full bg-brand-300"></span> Cancel online whenever your plans change</li>
        </ul>
    </div>

    {{-- Form side --}}
    <div class="flex flex-col px-6 py-8 sm:px-12 lg:px-16">
        <a href="{{ route('login') }}" aria-label="Medify home" class="w-fit lg:hidden">
            <x-logo />
        </a>

        <div class="flex flex-1 items-center justify-center py-10">
            <div class="animate-fade-up w-full @yield('card_width', 'max-w-md') rounded-[2rem] bg-white p-7 shadow-lift ring-1 ring-brand-100/70 sm:p-9">
                @yield('content')
            </div>
        </div>

        <p class="text-center text-xs text-slate-400">&copy; {{ date('Y') }} Medify. All rights reserved.</p>
    </div>
</div>
<x-toasts />
</body>
</html>
