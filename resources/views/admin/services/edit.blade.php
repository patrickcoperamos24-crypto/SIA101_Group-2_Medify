@extends('layouts.admin')
@section('title', 'Edit service')
@section('content')
    <h1>Edit Service</h1>
    <form method="POST" action="{{ route('admin.services.update', $service) }}">
        @csrf @method('PUT')
        @include('admin.services._form')
    </form>
@endsection