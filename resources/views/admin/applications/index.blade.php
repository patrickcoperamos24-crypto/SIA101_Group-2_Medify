@extends('layouts.admin')
@section('title', 'Doctor applications')
@section('content')
@php
    $current = request('status', 'pending');
    $tabs = ['pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected', 'all' => 'All'];
    $tiles = [
        ['pending', 'Awaiting review', 'amber', 'clock'],
        ['approved', 'Approved', 'green', 'check-circle'],
        ['rejected', 'Rejected', 'rose', 'x'],
    ];
@endphp

<x-page-header title="Doctor applications" subtitle="Review each applicant's license before creating a doctor account." />

{{-- Status overview --}}
<div class="grid gap-4 sm:grid-cols-3">
    @foreach ($tiles as [$key, $label, $tone, $icon])
        <a href="{{ route('admin.applications.index', ['status' => $key]) }}" class="!no-underline">
            <x-stat-tile :label="$label" :value="$counts[$key]" :tone="$tone" :icon="$icon" />
        </a>
    @endforeach
</div>

<nav class="no-scrollbar -mx-1 my-6 flex gap-2 overflow-x-auto px-1 pb-1" aria-label="Filter applications">
    @foreach ($tabs as $key => $label)
        <a href="{{ route('admin.applications.index', ['status' => $key]) }}"
            @class(['tab-pill shrink-0', 'tab-pill-on' => $current === $key, 'tab-pill-off' => $current !== $key])>
            {{ $label }}
            @if ($key !== 'all')<span class="opacity-70">{{ $counts[$key] }}</span>@endif
        </a>
    @endforeach
</nav>

<div class="space-y-3">
    @forelse ($applications as $a)
        <article class="card card-hover flex flex-wrap items-center gap-x-5 gap-y-4 !p-4 sm:!p-5">
            <span class="flex size-14 shrink-0 items-center justify-center rounded-2xl bg-linear-to-br from-brand-400 to-brand-700 text-xl font-extrabold text-white">
                {{ strtoupper(substr($a->name, 0, 1)) }}
            </span>
            <div class="min-w-0 flex-1 basis-56">
                <div class="flex flex-wrap items-center gap-2">
                    <p class="truncate text-base font-extrabold text-slate-900">{{ $a->name }}</p>
                    <x-status-badge :status="$a->status" />
                </div>
                <p class="mt-0.5 truncate text-sm text-slate-500">{{ $a->email }}</p>
                <div class="mt-2 flex flex-wrap gap-2 text-xs font-semibold">
                    <span class="rounded-full bg-brand-50 px-2.5 py-1 text-brand-700">{{ $a->specialization }}</span>
                    <span class="rounded-full bg-slate-100 px-2.5 py-1 text-slate-600">License {{ $a->license_number }}</span>
                </div>
            </div>
            <div class="flex w-full items-center justify-between gap-4 sm:w-auto sm:flex-col sm:items-end">
                <p class="text-xs text-slate-500">Submitted<br class="hidden sm:block"> <span class="font-semibold text-slate-700">{{ $a->created_at->format('M d, Y h:i A') }}</span></p>
                <a href="{{ route('admin.applications.show', $a) }}" @class(['btn btn-sm', 'btn-primary' => $a->isPending(), 'btn-outline' => ! $a->isPending()])>
                    {{ $a->isPending() ? 'Review' : 'View' }} <x-icon name="arrow-right" class="size-4" />
                </a>
            </div>
        </article>
    @empty
        <div class="card"><x-empty-state icon="document" title="No applications here" text="Doctor applications in this status will be listed here." /></div>
    @endforelse
</div>

{{ $applications->links() }}
@endsection
