<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>Medify Login</title></head>
<body>
    <h1>Medify Login</h1>
    @if ($errors->any())
        <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    @endif
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <label><input type="checkbox" name="remember"> Remember me</label>
        <button type="submit">Log in</button>
    </form>
    <a href="{{ route('register') }}">Create a patient account</a>
</body>
</html>