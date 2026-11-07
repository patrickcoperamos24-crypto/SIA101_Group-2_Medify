<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Medify Doctor</title>
</head>
<body>
    <nav>
        <strong>Medify (Doctor)</strong> |
        <a href="{{ route('doctor.dashboard') }}">Dashboard</a> |
        <a href="{{ route('doctor.appointments.index') }}">Appointments</a> |
        <a href="{{ route('doctor.schedule.index') }}">My schedule</a> |
        {{ auth()->user()->name }}
        <form method="POST" action="{{ route('logout') }}" style="display:inline">@csrf <button>Logout</button></form>
    </nav>
    <hr>

    @if (session('success')) <p style="color:green">{{ session('success') }}</p> @endif
    @if ($errors->any())
        <ul style="color:red">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    @endif

    @yield('content')
</body>
</html>