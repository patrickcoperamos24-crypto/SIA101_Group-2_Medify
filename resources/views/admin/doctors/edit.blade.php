@extends('layouts.admin')
@section('title', 'Edit doctor')
@section('content')
    <h1>Edit Doctor</h1>
    <form method="POST" action="{{ route('admin.doctors.update', $doctor) }}">
        @csrf @method('PUT')
        @include('admin.doctors._form')
    </form>
@endsection