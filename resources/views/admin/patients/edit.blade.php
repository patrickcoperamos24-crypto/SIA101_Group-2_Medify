@extends('layouts.admin')
@section('title', 'Edit patient')
@section('content')
    <h1>Edit Patient</h1>
    <form method="POST" action="{{ route('admin.patients.update', $patient) }}">
        @csrf @method('PUT')
        <p><label>Name <input name="name" value="{{ old('name', $patient->user->name) }}" required></label></p>
        <p><label>Email <input type="email" name="email" value="{{ old('email', $patient->user->email) }}" required></label></p>
        <p><label>Phone <input name="phone" value="{{ old('phone', $patient->phone) }}"></label></p>
        <p><label>Address <input name="address" value="{{ old('address', $patient->address) }}"></label></p>
        <p><label>New password (leave blank to keep) <input type="password" name="password"></label></p>
        <button>Save</button>
        <a href="{{ route('admin.patients.index') }}">Back</a>
    </form>
@endsection