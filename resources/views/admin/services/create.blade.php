@extends('layouts.admin')
@section('title', 'Add service')
@section('content')
    <h1>Add Service</h1>
    <form method="POST" action="{{ route('admin.services.store') }}">
        @csrf
        @include('admin.services._form')
    </form>
@endsection