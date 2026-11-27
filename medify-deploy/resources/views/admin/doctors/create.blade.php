@extends('layouts.admin')
@section('title', 'Add doctor')
@section('content')
    <x-page-header title="Add doctor" subtitle="Create a doctor account. The doctor can then manage their own schedule and profile." :back="route('admin.doctors.index')" back-label="Back to doctors" />

    <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_19rem]">
        <form method="POST" action="{{ route('admin.doctors.store') }}" class="card !p-6 sm:!p-8">
            @csrf
            @include('admin.doctors._form')
        </form>

        <aside class="card lg:sticky lg:top-24">
            <span class="flex size-11 items-center justify-center rounded-2xl bg-brand-50 text-brand-700"><x-icon name="info" class="size-6" /></span>
            <h2 class="!mb-2 !mt-4 text-base font-extrabold text-slate-900">Before you save</h2>
            <p class="!m-0 text-sm leading-relaxed text-slate-500">The doctor signs in with the email and password you set here. After signing in they can add their availability, photo and short bio from their own portal.</p>
        </aside>
    </div>
@endsection
