@props(['status'])

@php
    $styles = [
        'pending' => ['bg-amber-50 text-amber-700 ring-amber-200', 'bg-amber-500'],
        'approved' => ['bg-green-50 text-green-700 ring-green-200', 'bg-emerald-500'],
        'rejected' => ['bg-rose-50 text-rose-600 ring-rose-200', 'bg-rose-500'],
        'cancelled' => ['bg-slate-100 text-slate-600 ring-slate-200', 'bg-slate-400'],
        'completed' => ['bg-brand-50 text-brand-700 ring-brand-200', 'bg-brand-500'],
    ];
    [$cls, $dot] = $styles[$status] ?? ['bg-slate-100 text-slate-600 ring-slate-200', 'bg-slate-400'];
@endphp

<span {{ $attributes->class(['inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset', $cls]) }}>
    <span class="size-1.5 rounded-full {{ $dot }}"></span>{{ ucfirst($status) }}
</span>
