@extends('layouts.admin')
@section('title', 'Patients')
@section('content')
    <x-page-header title="Patients" subtitle="Registered patient accounts and how many appointments each has made.">
        <span class="rounded-xl bg-white px-4 py-2 text-sm font-semibold text-slate-600 shadow-card ring-1 ring-brand-100/70">
            {{ $patients->total() }} {{ \Illuminate\Support\Str::plural('patient', $patients->total()) }}{{ $search ? ' found' : '' }}
        </span>
    </x-page-header>

    <form method="GET" action="{{ route('admin.patients.index') }}">
        <span class="relative block min-w-0 flex-1 basis-64">
            <x-icon name="search" class="pointer-events-none absolute left-3.5 top-1/2 size-4 -translate-y-1/2 text-slate-400" />
            <input name="q" value="{{ $search }}" placeholder="Search name or email" class="!w-full !pl-10">
        </span>
        <button>Search</button>
        @if ($search)<a href="{{ route('admin.patients.index') }}">Clear</a>@endif
    </form>

    @if ($patients->count())
        <div class="mt-6 grid gap-5 sm:grid-cols-2 2xl:grid-cols-3">
            @foreach ($patients as $p)
                <article class="card card-hover flex flex-col !p-5">
                    <div class="flex items-start gap-4">
                        <x-patient-photo :patient="$p" size="size-14" rounded="rounded-2xl" />
                        <div class="min-w-0 flex-1">
                            <h2 class="!m-0 truncate text-base font-extrabold text-slate-900">{{ $p->user->name }}</h2>
                            <p class="truncate text-sm text-slate-500">{{ $p->user->email }}</p>
                        </div>
                        <span class="shrink-0 rounded-xl bg-brand-50 px-3 py-1.5 text-center leading-none text-brand-700">
                            <span class="block text-lg font-extrabold">{{ $p->appointments_count }}</span>
                            <span class="mt-0.5 block text-[10px] font-bold uppercase tracking-wider opacity-80">{{ \Illuminate\Support\Str::plural('Visit', $p->appointments_count) }}</span>
                        </span>
                    </div>

                    <div class="mt-4 space-y-2 border-t border-slate-100 pt-4 text-sm">
                        <div class="flex items-center gap-2.5 text-slate-600"><x-icon name="user" class="size-4 text-slate-400" /><span>{{ $p->phone ?: 'No phone' }}</span></div>
                        <div class="flex items-center gap-2.5 text-slate-600"><x-icon name="home" class="size-4 text-slate-400" /><span class="truncate">{{ $p->address ?: 'No address' }}</span></div>
                    </div>

                    <div class="mt-5 flex items-center gap-2 pt-1">
                        <a href="{{ route('admin.patients.edit', $p) }}" class="btn btn-sm btn-outline flex-1"><x-icon name="pencil" class="size-4" /> Edit</a>
                        <form method="POST" action="{{ route('admin.patients.destroy', $p) }}">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this patient and all their appointments?')"><x-icon name="trash" class="size-4" /> Delete</button>
                        </form>
                    </div>
                </article>
            @endforeach
        </div>
    @else
        <div class="card mt-6"><x-empty-state icon="users" title="No patients found" :text="$search ? 'No patients match your search.' : 'Patient accounts will appear here after registration.'" /></div>
    @endif

    {{ $patients->links() }}
@endsection
