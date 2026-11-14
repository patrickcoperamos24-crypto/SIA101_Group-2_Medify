@extends('layouts.admin')
@section('title', 'Services')
@section('content')
    <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1>Services</h1>
            <p class="mb-0 mt-1">The consultation types patients can choose when booking.</p>
        </div>
        <a href="{{ route('admin.services.create') }}"
            class="inline-flex items-center rounded-lg bg-blue-700 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800 hover:no-underline">
            + Add service
        </a>
    </div>

    <table>
        <tr><th>Service</th><th>Price</th><th>Appointments</th><th>Status</th><th>Actions</th></tr>
        @forelse ($services as $s)
            <tr>
                <td class="font-semibold text-slate-900">{{ $s->service_name }}</td>
                <td>₱{{ number_format($s->price, 2) }}</td>
                <td>{{ $s->appointments_count }}</td>
                <td>
                    <span @class([
                        'inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset',
                        'bg-green-50 text-green-700 ring-green-200' => $s->is_active,
                        'bg-slate-100 text-slate-600 ring-slate-200' => ! $s->is_active,
                    ])>{{ $s->is_active ? 'Active' : 'Inactive' }}</span>
                </td>
                <td>
                    <div class="flex items-center gap-3">
                        <a href="{{ route('admin.services.edit', $s) }}">Edit</a>
                        <form method="POST" action="{{ route('admin.services.destroy', $s) }}">
                            @csrf @method('DELETE')
                            <button onclick="return confirm('Delete this service?')">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="5">No services yet.</td></tr>
        @endforelse
    </table>
@endsection