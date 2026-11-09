@extends('layouts.admin')
@section('title', 'Services')
@section('content')
    <h1>Services</h1>
    <p><a href="{{ route('admin.services.create') }}">+ Add service</a></p>

    <table border="1" cellpadding="6">
        <tr><th>Service</th><th>Price</th><th>Appointments</th><th>Status</th><th>Actions</th></tr>
        @forelse ($services as $s)
            <tr>
                <td>{{ $s->service_name }}</td>
                <td>{{ number_format($s->price, 2) }}</td>
                <td>{{ $s->appointments_count }}</td>
                <td>{{ $s->is_active ? 'Active' : 'Inactive' }}</td>
                <td>
                    <a href="{{ route('admin.services.edit', $s) }}">Edit</a>
                    <form method="POST" action="{{ route('admin.services.destroy', $s) }}" style="display:inline">
                        @csrf @method('DELETE')
                        <button onclick="return confirm('Delete this service?')">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5">No services yet.</td></tr>
        @endforelse
    </table>
@endsection