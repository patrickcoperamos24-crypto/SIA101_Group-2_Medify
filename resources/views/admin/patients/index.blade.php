@extends('layouts.admin')
@section('title', 'Patients')
@section('content')
    <h1>Patients</h1>

    <form method="GET" action="{{ route('admin.patients.index') }}">
        <input name="q" value="{{ $search }}" placeholder="Search name or email">
        <button>Search</button>
    </form>

    <table border="1" cellpadding="6">
        <tr><th>Name</th><th>Email</th><th>Phone</th><th>Address</th><th>Appointments</th><th>Actions</th></tr>
        @forelse ($patients as $p)
            <tr>
                <td>{{ $p->user->name }}</td>
                <td>{{ $p->user->email }}</td>
                <td>{{ $p->phone }}</td>
                <td>{{ $p->address }}</td>
                <td>{{ $p->appointments_count }}</td>
                <td>
                    <a href="{{ route('admin.patients.edit', $p) }}">Edit</a>
                    <form method="POST" action="{{ route('admin.patients.destroy', $p) }}" style="display:inline">
                        @csrf @method('DELETE')
                        <button onclick="return confirm('Delete this patient and all their appointments?')">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6">No patients found.</td></tr>
        @endforelse
    </table>

    {{ $patients->links() }}
@endsection