<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Medify Admin</title>
</head>
<body>
    <nav>
        <strong>Medify (Admin)</strong> |
        <a href="{{ route('admin.dashboard') }}">Dashboard</a> |
        <a href="{{ route('admin.appointments.index') }}">Appointments</a> |
        <a href="{{ route('admin.patients.index') }}">Patients</a> |
        <a href="{{ route('admin.doctors.index') }}">Doctors</a> |
        <a href="{{ route('admin.services.index') }}">Services</a> |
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