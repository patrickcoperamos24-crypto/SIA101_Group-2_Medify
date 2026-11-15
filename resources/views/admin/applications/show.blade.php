@extends('layouts.admin')
@section('title', 'Review application')
@section('content')
    <a href="{{ route('admin.applications.index') }}">&larr; Back to applications</a>

    <div class="mt-4 flex flex-wrap items-center gap-3">
        <h1 class="mb-0">{{ $application->name }}</h1>
        <x-status-badge :status="$application->status" />
    </div>
    <p>Submitted {{ $application->created_at->format('M d, Y h:i A') }}</p>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">

        {{-- Details --}}
        <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
            <h2 class="mt-0">Applicant details</h2>
            <dl class="space-y-3 text-sm">
                <div><dt class="text-slate-500">Email</dt><dd class="font-semibold text-slate-900">{{ $application->email }}</dd></div>
                <div><dt class="text-slate-500">Specialization</dt><dd class="font-semibold text-slate-900">{{ $application->specialization }}</dd></div>
                <div><dt class="text-slate-500">PRC license number</dt><dd class="font-semibold text-slate-900">{{ $application->license_number }}</dd></div>
            </dl>

            @if ($application->isPending())
                <div class="mt-6 rounded-xl bg-amber-50 p-4 text-sm text-amber-800">
                    Compare the name and license number above with the image, and verify them with the official PRC record before approving.
                </div>

                <div class="mt-6 flex flex-wrap items-start gap-4">
                    <form method="POST" action="{{ route('admin.applications.approve', $application) }}"
                        onsubmit="return confirm('Approve this application and create the doctor account?')">
                        @csrf
                        @method('PATCH')
                        <button type="submit">Approve and create account</button>
                    </form>
                </div>

                <form method="POST" action="{{ route('admin.applications.reject', $application) }}" class="mt-6">
                    @csrf
                    @method('PATCH')
                    <label>Reason for rejection
                        <textarea name="reason" rows="3" required maxlength="255" placeholder="e.g. License number does not match the record">{{ old('reason') }}</textarea>
                    </label>
                    <button type="submit" class="mt-3">Reject application</button>
                </form>
            @else
                <div class="mt-6 rounded-xl bg-slate-50 p-4 text-sm text-slate-600">
                    {{ ucfirst($application->status) }} by {{ $application->reviewer?->name ?? 'an administrator' }}
                    on {{ $application->reviewed_at?->format('M d, Y h:i A') }}.
                    @if ($application->rejection_reason)
                        <div class="mt-2"><span class="font-semibold">Reason:</span> {{ $application->rejection_reason }}</div>
                    @endif
                </div>
            @endif
        </div>

        {{-- License proof --}}
        <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
            <h2 class="mt-0">License proof</h2>
            @if ($application->license_path)
                @if ($isPdf)
                    <iframe src="{{ route('admin.applications.license', $application) }}" class="h-[32rem] w-full rounded-xl border border-slate-200"></iframe>
                    <p class="text-xs"><a href="{{ route('admin.applications.license', $application) }}" target="_blank" rel="noopener">Open PDF in a new tab</a></p>
                @else
                    <a href="{{ route('admin.applications.license', $application) }}" target="_blank" rel="noopener">
                        <img src="{{ route('admin.applications.license', $application) }}" alt="License of {{ $application->name }}"
                            class="max-h-[32rem] w-full rounded-xl border border-slate-200 object-contain">
                    </a>
                    <p class="text-xs">Click the image to open it full size.</p>
                @endif
            @else
                <p>The license file was deleted when this application was rejected.</p>
            @endif
        </div>
    </div>
@endsection