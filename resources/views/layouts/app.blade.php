<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Medify')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 antialiased">

    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">
            <a href="{{ route('login') }}" class="flex items-center gap-2">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-700 text-xl font-bold text-white">
                    M
                </div>
                <span class="text-2xl font-bold tracking-tight text-slate-900">
                    Medify<span class="text-blue-700">.</span>
                </span>
            </a>

            <span class="text-sm text-slate-500">
                Your health, our priority.
            </span>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="py-6 text-center text-sm text-slate-400">
        &copy; {{ date('Y') }} Medify. All rights reserved.
    </footer>

</body>
</html>