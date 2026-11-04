<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>Medify Register</title></head>
<body>
    <h1>Patient Registration</h1>
    @if ($errors->any())
        <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    @endif
    <form method="POST" action="{{ route('register') }}">
        @csrf
        <input type="text" name="name" value="{{ old('name') }}" placeholder="Full name" required>
        <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" required>
        <input type="text" name="phone" value="{{ old('phone') }}" placeholder="Phone">
        <input type="text" name="address" value="{{ old('address') }}" placeholder="Address">
        <input type="password" name="password" placeholder="Password (min 8)" required>
        <input type="password" name="password_confirmation" placeholder="Confirm password" required>
        <button type="submit">Register</button>
    </form>
    <a href="{{ route('login') }}">Back to login</a>
</body>
</html>