@extends('layouts.admin')
@section('title', 'Doctors')
@section('content')
@php
    $activeCount = $doctors->where('is_active', true)->count();
    $specialties = $doctors->groupBy('specialization')->map->count()->sortDesc();
@endphp

<x-page-header title="Doctors" subtitle="Manage doctor accounts and see who is available for booking.">
    <a href="{{ route('admin.doctors.create') }}" class="btn btn-primary"><x-icon name="plus-circle" class="size-5" /> Add doctor</a>
</x-page-header>

@if ($doctors->count())
    {{-- Overview --}}
    <div class="mb-6 grid gap-4 lg:grid-cols-[repeat(3,minmax(0,1fr))_minmax(0,1.6fr)]">
        <x-stat-tile label="Doctors" :value="$doctors->count()" tone="blue" icon="heart" />
        <x-stat-tile label="Active" :value="$activeCount" tone="green" icon="check-circle" :delay="80" />
        <x-stat-tile label="Inactive" :value="$doctors->count() - $activeCount" tone="slate" icon="clock" :delay="160" />
        <div class="card !p-5 sm:col-span-2 lg:col-span-1">
            <p class="text-sm font-semibold text-slate-500">Specialties</p>
            <div class="mt-3 flex flex-wrap gap-2">
                @foreach ($specialties as $name => $count)
                    <span class="rounded-full bg-brand-50 px-3 py-1 text-xs font-bold text-brand-700">{{ $name }} <span class="opacity-60">{{ $count }}</span></span>
                @endforeach
            </div>
        </div>
    </div>

    <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
        @foreach ($doctors as $d)
            <article @class(['card card-hover flex flex-col !p-0 overflow-hidden', 'opacity-80' => ! $d->is_active])>
                <div class="flex items-center gap-4 bg-linear-to-br from-brand-50 to-amber-50/60 p-5">
                    <x-doctor-photo :doctor="$d" size="size-16" rounded="rounded-2xl" bg="bg-white" />
                    <div class="min-w-0 flex-1">
                        <h2 class="!m-0 truncate text-base font-extrabold text-slate-900">{{ $d->user->name }}</h2>
                        <p class="truncate text-sm font-semibold text-brand-700">{{ $d->specialization }}</p>
                        <span @class([
                            'mt-2 inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset',
                            'bg-green-50 text-green-700 ring-green-200' => $d->is_active,
                            'bg-slate-100 text-slate-600 ring-slate-200' => ! $d->is_active,
                        ])><span class="size-1.5 rounded-full {{ $d->is_active ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>{{ $d->is_active ? 'Active' : 'Inactive' }}</span>
                    </div>
                </div>
                <div class="flex-1 space-y-2.5 p-5 text-sm">
                    <p class="flex items-center gap-2.5 text-slate-600"><x-icon name="envelope" class="size-4 text-slate-400" /> <span class="truncate">{{ $d->user->email }}</span></p>
                    <p class="flex items-center gap-2.5 text-slate-600"><x-icon name="clock" class="size-4 text-slate-400" />
                        {{ $d->schedules_count }} availability {{ \Illuminate\Support\Str::plural('period', $d->schedules_count) }}
                    </p>
                </div>
                <div class="p-5 pt-0">
                    <a href="{{ route('admin.doctors.edit', $d) }}" class="btn btn-outline w-full"><x-icon name="pencil" class="size-4" /> Edit doctor</a>
                </div>
            </article>
        @endforeach
    </div>
@else
    <div class="card">
        <x-empty-state icon="heart" title="No doctors yet" text="Add a doctor account, or approve a doctor application.">
            <a href="{{ route('admin.doctors.create') }}" class="btn btn-primary">Add doctor</a>
        </x-empty-state>
    </div>
@endif
@endsection
