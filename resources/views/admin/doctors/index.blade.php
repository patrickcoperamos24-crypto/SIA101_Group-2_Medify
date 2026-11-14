@extends('layouts.admin')
@section('title', 'Doctors')
@section('content')
    <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1>Doctors</h1>
            <p class="mb-0 mt-1">Manage doctor accounts and see who is available for booking.</p>
        </div>
        <a href="{{ route('admin.doctors.create') }}"
            class="inline-flex items-center rounded-lg bg-blue-700 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800 hover:no-underline">
            + Add doctor
        </a>
    </div>

    <table>
        <tr><th>Name</th><th>Email</th><th>Specialization</th><th>Schedules</th><th>Status</th><th>Action</th></tr>
        @forelse ($doctors as $d)
            <tr>
                <td class="font-semibold text-slate-900">{{ $d->user->name }}</td>
                <td>{{ $d->user->email }}</td>
                <td>{{ $d->specialization }}</td>
                <td>{{ $d->schedules_count }}</td>
                <td>
                    <span @class([
                        'inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset',
                        'bg-green-50 text-green-700 ring-green-200' => $d->is_active,
                        'bg-slate-100 text-slate-600 ring-slate-200' => ! $d->is_active,
                    ])>{{ $d->is_active ? 'Active' : 'Inactive' }}</span>
                </td>
                <td><a href="{{ route('admin.doctors.edit', $d) }}">Edit</a></td>
            </tr>
        @empty
            <tr><td colspan="6">No doctors yet.</td></tr>
        @endforelse
    </table>
@endsection