@extends('layouts.admin')
@section('title', 'Add service')
@section('content')
    <x-page-header title="Add service" subtitle="Add a consultation type patients can choose when booking." :back="route('admin.services.index')" back-label="Back to services" />

    <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_19rem]">
        <form method="POST" action="{{ route('admin.services.store') }}" class="card !p-6 sm:!p-8">
            @csrf
            @include('admin.services._form')
        </form>

        <aside class="card lg:sticky lg:top-24">
            <span class="flex size-11 items-center justify-center rounded-2xl bg-brand-50 text-brand-700"><x-icon name="info" class="size-6" /></span>
            <h2 class="!mb-2 !mt-4 text-base font-extrabold text-slate-900">Before you save</h2>
            <p class="!m-0 text-sm leading-relaxed text-slate-500">Use a clear service name and the price in pesos. Patients see both when choosing a service during booking.</p>
        </aside>
    </div>
@endsection
