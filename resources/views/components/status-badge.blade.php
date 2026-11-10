@props(['status'])

@php
    $styles = [
        'pending' => 'bg-amber-50 text-amber-700 ring-amber-200',
        'approved' => 'bg-green-50 text-green-700 ring-green-200',
        'rejected' => 'bg-red-50 text-red-700 ring-red-200',
        'cancelled' => 'bg-slate-100 text-slate-600 ring-slate-200',
        'completed' => 'bg-blue-50 text-blue-700 ring-blue-200',
    ];
@endphp

<span {{ $attributes->class([
    'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset',
    $styles[$status] ?? 'bg-slate-100 text-slate-600 ring-slate-200',
]) }}>{{ ucfirst($status) }}</span>