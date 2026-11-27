@extends('layouts.admin')
@section('title', 'Review application')
@section('content')
<x-page-header :title="$application->name"
    :subtitle="'Submitted '.$application->created_at->format('M d, Y h:i A')"
    :back="route('admin.applications.index')" back-label="Back to applications">
    <x-status-badge :status="$application->status" class="!px-3.5 !py-1.5 !text-sm" />
</x-page-header>

<div class="grid items-start gap-6 xl:grid-cols-[22rem_minmax(0,1fr)]">

    {{-- Applicant + decision --}}
    <div class="space-y-6 xl:sticky xl:top-24">
        <section class="card">
            <div class="flex items-center gap-4">
                <span class="flex size-16 shrink-0 items-center justify-center rounded-2xl bg-linear-to-br from-brand-400 to-brand-700 text-2xl font-extrabold text-white">{{ strtoupper(substr($application->name, 0, 1)) }}</span>
                <div class="min-w-0">
                    <h2 class="!m-0 truncate text-lg font-extrabold text-slate-900">{{ $application->name }}</h2>
                    <p class="truncate text-sm text-slate-500">{{ $application->email }}</p>
                </div>
            </div>
            <dl class="mt-5 space-y-3 border-t border-slate-100 pt-5 text-sm">
                <div class="flex items-center justify-between gap-3"><dt class="text-slate-500">Specialization</dt><dd class="font-bold text-slate-900">{{ $application->specialization }}</dd></div>
                <div class="flex items-center justify-between gap-3"><dt class="text-slate-500">PRC license no.</dt><dd class="font-bold text-slate-900">{{ $application->license_number }}</dd></div>
                <div class="flex items-center justify-between gap-3"><dt class="text-slate-500">Submitted</dt><dd class="font-bold text-slate-900">{{ $application->created_at->format('M d, Y') }}</dd></div>
            </dl>
        </section>

        @if ($application->isPending())
            <section class="card">
                <h2 class="!mb-3 !mt-0 text-lg font-extrabold text-slate-900">Decision</h2>
                <div class="mb-5 flex gap-3 rounded-2xl bg-amber-50 p-4 text-sm text-amber-800">
                    <x-icon name="info" class="mt-0.5 size-5 shrink-0" />
                    <p class="!m-0 !text-amber-800">Compare the name and license number with the image, and verify them with the official PRC record before approving.</p>
                </div>

                <form method="POST" action="{{ route('admin.applications.approve', $application) }}"
                    onsubmit="return confirm('Approve this application and create the doctor account?')">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-primary btn-lg w-full"><x-icon name="check-circle" class="size-5" /> Approve and create account</button>
                </form>

                <div class="my-5 flex items-center gap-3 text-xs font-semibold uppercase tracking-wider text-slate-400"><span class="h-px flex-1 bg-slate-200"></span>or<span class="h-px flex-1 bg-slate-200"></span></div>

                <form method="POST" action="{{ route('admin.applications.reject', $application) }}">
                    @csrf
                    @method('PATCH')
                    <label for="reason" class="field-label">Reason for rejection</label>
                    <textarea id="reason" name="reason" rows="3" required maxlength="255" class="field resize-y" placeholder="e.g. License number does not match the record">{{ old('reason') }}</textarea>
                    <button type="submit" class="btn btn-danger mt-3 w-full">Reject application</button>
                </form>
            </section>
        @else
            <section class="card">
                <h2 class="!mb-3 !mt-0 text-lg font-extrabold text-slate-900">Review outcome</h2>
                <div class="rounded-2xl bg-slate-50 p-4 text-sm text-slate-600">
                    {{ ucfirst($application->status) }} by {{ $application->reviewer?->name ?? 'an administrator' }}
                    on {{ $application->reviewed_at?->format('M d, Y h:i A') }}.
                    @if ($application->rejection_reason)
                        <div class="mt-2"><span class="font-semibold">Reason:</span> {{ $application->rejection_reason }}</div>
                    @endif
                </div>
            </section>
        @endif
    </div>

    {{-- License proof --}}
    <section class="card min-w-0">
        <div class="mb-4 flex items-center justify-between gap-3">
            <div>
                <h2 class="!m-0 text-lg font-extrabold text-slate-900">License proof</h2>
                <p class="text-sm text-slate-500">Check the name and number against the details on the left.</p>
            </div>
            @if ($application->license_path)
                <a href="{{ route('admin.applications.license', $application) }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline">Open full size</a>
            @endif
        </div>
        @if ($application->license_path)
            @if ($isPdf)
                <iframe src="{{ route('admin.applications.license', $application) }}" class="h-[36rem] w-full rounded-2xl border border-slate-200"></iframe>
            @else
                <a href="{{ route('admin.applications.license', $application) }}" target="_blank" rel="noopener" class="block overflow-hidden rounded-2xl bg-slate-50 ring-1 ring-slate-200">
                    <img src="{{ route('admin.applications.license', $application) }}" alt="License of {{ $application->name }}"
                        class="max-h-[36rem] w-full object-contain">
                </a>
            @endif
        @else
            <x-empty-state icon="document" title="License file removed" text="The license file was deleted when this application was rejected." />
        @endif
    </section>
</div>
@endsection
