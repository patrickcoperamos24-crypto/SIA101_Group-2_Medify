@extends('layouts.admin')
@section('title', 'Doctor applications')
@section('content')
    <h1>Doctor Applications</h1>
    <p>Review each applicant's license before creating a doctor account.</p>

    @php $current = request('status', 'pending'); @endphp
    <div class="my-5 flex flex-wrap gap-2">
        @foreach (['pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected', 'all' => 'All'] as $key => $label)
            <a href="{{ route('admin.applications.index', ['status' => $key]) }}"
                @class([
                    'rounded-full px-4 py-1.5 text-sm font-semibold ring-1 ring-inset hover:no-underline',
                    'bg-blue-700 text-white ring-blue-700' => $current === $key,
                    'bg-white text-slate-600 ring-slate-300 hover:bg-slate-50' => $current !== $key,
                ])>
                {{ $label }}
                @if ($key !== 'all')
                    <span class="ml-1 opacity-70">{{ $counts[$key] }}</span>
                @endif
            </a>
        @endforeach
    </div>

    <table>
        <tr><th>Submitted</th><th>Name</th><th>Email</th><th>Specialization</th><th>License no.</th><th>Status</th><th>Action</th></tr>
        @forelse ($applications as $a)
            <tr>
                <td>{{ $a->created_at->format('M d, Y h:i A') }}</td>
                <td class="font-semibold text-slate-900">{{ $a->name }}</td>
                <td>{{ $a->email }}</td>
                <td>{{ $a->specialization }}</td>
                <td>{{ $a->license_number }}</td>
                <td><x-status-badge :status="$a->status" /></td>
                <td><a href="{{ route('admin.applications.show', $a) }}">{{ $a->isPending() ? 'Review' : 'View' }}</a></td>
            </tr>
        @empty
            <tr><td colspan="7">No applications here.</td></tr>
        @endforelse
    </table>

    {{ $applications->links() }}
@endsection