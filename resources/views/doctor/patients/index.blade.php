@extends('layouts.doctor')
@section('title', 'My patients')
@section('content')
    <x-page-header title="My patients"
        subtitle="Patients who have booked an appointment with you. Only you and the clinic admin can see this list.">
        <span class="rounded-xl bg-white px-4 py-2 text-sm font-semibold text-slate-600 shadow-card ring-1 ring-brand-100/70">
            {{ $patients->total() }} {{ \Illuminate\Support\Str::plural('patient', $patients->total()) }}
        </span>
    </x-page-header>

    <form method="GET" action="{{ route('doctor.patients.index') }}">
        <span class="relative block min-w-0 flex-1 basis-64">
            <x-icon name="search" class="pointer-events-none absolute left-3.5 top-1/2 size-4 -translate-y-1/2 text-slate-400" />
            <input name="q" value="{{ $search }}" placeholder="Search name or email" class="!w-full !pl-10">
        </span>
        <button>Search</button>
        @if ($search)
            <a href="{{ route('doctor.patients.index') }}">Clear</a>
        @endif
    </form>

    @if ($patients->count())
        <div class="mt-6 grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
            @foreach ($patients as $p)
                <a href="{{ route('doctor.patients.show', $p) }}"
                    class="group card card-hover flex flex-col !p-5 !no-underline">
                    <div class="flex items-center gap-4">
                        <x-patient-photo :patient="$p" size="size-14" rounded="rounded-2xl" />
                        <div class="min-w-0 flex-1">
                            <p class="truncate font-extrabold text-slate-900 transition group-hover:text-brand-700">{{ $p->user->name }}</p>
                            <p class="truncate text-sm text-slate-500">{{ $p->user->email }}</p>
                            @if ($p->phone)<p class="text-xs text-slate-400">{{ $p->phone }}</p>@endif
                        </div>
                    </div>
                    <div class="mt-5 grid grid-cols-2 gap-3 border-t border-slate-100 pt-4 text-sm">
                        <div>
                            <p class="text-xs font-semibold text-slate-400">Visits</p>
                            <p class="font-extrabold text-slate-900">{{ $p->visits_count }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-slate-400">Last appointment</p>
                            <p class="font-extrabold text-slate-900">{{ \Carbon\Carbon::parse($p->last_visit)->format('M d, Y') }}</p>
                        </div>
                    </div>
                    <span class="link-arrow mt-4">View profile <x-icon name="arrow-right" class="size-4" /></span>
                </a>
            @endforeach
        </div>
    @else
        <div class="card mt-6">
            <x-empty-state icon="users" title="No patients found"
                :text="$search ? 'No patients match your search.' : 'Patients appear here after they book with you.'" />
        </div>
    @endif

    {{ $patients->links() }}
@endsection
