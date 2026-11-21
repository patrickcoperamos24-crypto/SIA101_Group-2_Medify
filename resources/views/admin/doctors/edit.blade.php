@extends('layouts.admin')
@section('title', 'Edit doctor')
@section('content')
    <x-page-header title="Edit doctor" subtitle="Update this doctor's account and professional details." :back="route('admin.doctors.index')" back-label="Back to doctors" />

    <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_19rem]">
        <form method="POST" action="{{ route('admin.doctors.update', $doctor) }}" class="card !p-6 sm:!p-8">
            @csrf @method('PUT')
            @include('admin.doctors._form')
        </form>

        <aside class="card lg:sticky lg:top-24">
            <span class="flex size-11 items-center justify-center rounded-2xl bg-brand-50 text-brand-700"><x-icon name="info" class="size-6" /></span>
            <h2 class="!mb-2 !mt-4 text-base font-extrabold text-slate-900">Good to know</h2>
            <p class="!m-0 text-sm leading-relaxed text-slate-500">Leave the password blank to keep the current one. Doctors manage their own photo, bio and weekly schedule from their portal.</p>
        </aside>
    </div>
@endsection
