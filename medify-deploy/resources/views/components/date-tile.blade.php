@props(['date', 'tone' => 'brand'])

@php
    $d = $date instanceof \Carbon\CarbonInterface ? $date : \Carbon\Carbon::parse($date);
    $tones = [
        'brand' => 'bg-brand-50 text-brand-700',
        'amber' => 'bg-amber-50 text-amber-700',
        'green' => 'bg-green-50 text-green-700',
        'rose' => 'bg-rose-50 text-rose-600',
        'slate' => 'bg-slate-100 text-slate-600',
    ];
@endphp

<span {{ $attributes->class(['flex size-14 shrink-0 flex-col items-center justify-center rounded-2xl leading-none', $tones[$tone] ?? $tones['brand']]) }}>
    <span class="text-[10px] font-bold uppercase tracking-wider opacity-80">{{ $d->format('M') }}</span>
    <span class="mt-1 text-xl font-extrabold">{{ $d->format('j') }}</span>
    <span class="mt-0.5 text-[10px] font-semibold opacity-70">{{ $d->format('D') }}</span>
</span>
