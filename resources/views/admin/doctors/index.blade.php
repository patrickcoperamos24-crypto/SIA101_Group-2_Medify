@extends('layouts.admin')
@section('title', 'Doctors')
@section('content')
    <h1>Doctors</h1>
    <p><a href="{{ route('admin.doctors.create') }}">+ Add doctor</a></p>

    <table border="1" cellpadding="6">
        <tr><th>Name</th><th>Email</th><th>Specialization</th><th>Schedules</th><th>Status</th><th>Action</th></tr>
        @forelse ($doctors as $d)
            <tr>
                <td>{{ $d->user->name }}</td>
                <td>{{ $d->user->email }}</td>
                <td>{{ $d->specialization }}</td>
                <td>{{ $d->schedules_count }}</td>
                <td>{{ $d->is_active ? 'Active' : 'Inactive' }}</td>
                <td><a href="{{ route('admin.doctors.edit', $d) }}">Edit</a></td>
            </tr>
        @empty
            <tr><td colspan="6">No doctors yet.</td></tr>
        @endforelse
    </table>
@endsection