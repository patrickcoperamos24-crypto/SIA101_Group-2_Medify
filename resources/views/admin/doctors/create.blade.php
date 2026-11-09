@extends('layouts.admin')
@section('title', 'Add doctor')
@section('content')
    <h1>Add Doctor</h1>
    <form method="POST" action="{{ route('admin.doctors.store') }}">
        @csrf
        @include('admin.doctors._form')
    </form>
@endsection