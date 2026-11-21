@extends('layouts.admin')
@section('title', 'Services')
@section('content')
@php $activeCount = $services->where('is_active', true)->count(); @endphp

<x-page-header title="Services" subtitle="The consultation types patients can choose when booking.">
    <a href="{{ route('admin.services.create') }}" class="btn btn-primary"><x-icon name="plus-circle" class="size-5" /> Add service</a>
</x-page-header>

@if ($services->count())
    <div class="mb-6 grid gap-4 sm:grid-cols-3">
        <x-stat-tile label="Services" :value="$services->count()" tone="blue" icon="sparkles" />
        <x-stat-tile label="Active" :value="$activeCount" tone="green" icon="check-circle" :delay="80" />
        <x-stat-tile label="Inactive" :value="$services->count() - $activeCount" tone="slate" icon="clock" :delay="160" />
    </div>

    <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
        @foreach ($services as $s)
            <article @class(['card card-hover flex flex-col', 'opacity-80' => ! $s->is_active])>
                <div class="flex items-start justify-between gap-3">
                    <span class="flex size-12 items-center justify-center rounded-2xl bg-brand-50 text-brand-700"><x-icon name="sparkles" class="size-6" /></span>
                    <span @class([
                        'inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset',
                        'bg-green-50 text-green-700 ring-green-200' => $s->is_active,
                        'bg-slate-100 text-slate-600 ring-slate-200' => ! $s->is_active,
                    ])><span class="size-1.5 rounded-full {{ $s->is_active ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>{{ $s->is_active ? 'Active' : 'Inactive' }}</span>
                </div>

                <h2 class="!mb-0 !mt-4 text-lg font-extrabold text-slate-900">{{ $s->service_name }}</h2>
                <p class="mt-1 text-3xl font-extrabold tracking-tight text-brand-700">₱{{ number_format($s->price, 2) }}</p>
                <p class="mt-2 flex items-center gap-2 text-sm text-slate-500"><x-icon name="calendar" class="size-4 text-slate-400" /> {{ $s->appointments_count }} {{ \Illuminate\Support\Str::plural('appointment', $s->appointments_count) }} booked</p>

                <div class="mt-5 flex items-center gap-2 border-t border-slate-100 pt-4">
                    <a href="{{ route('admin.services.edit', $s) }}" class="btn btn-sm btn-outline flex-1"><x-icon name="pencil" class="size-4" /> Edit</a>
                    <form method="POST" action="{{ route('admin.services.destroy', $s) }}">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this service?')"><x-icon name="trash" class="size-4" /> Delete</button>
                    </form>
                </div>
            </article>
        @endforeach
    </div>
@else
    <div class="card">
        <x-empty-state icon="sparkles" title="No services yet" text="Add the consultation types patients can choose when booking.">
            <a href="{{ route('admin.services.create') }}" class="btn btn-primary">Add service</a>
        </x-empty-state>
    </div>
@endif
@endsection
