@props(['label', 'value', 'tone' => 'blue', 'delay' => 0])

@php
    $tones = [
        'blue' => ['bg-blue-50', 'text-blue-700'],
        'amber' => ['bg-amber-50', 'text-amber-700'],
        'green' => ['bg-emerald-50', 'text-emerald-700'],
        'rose' => ['bg-rose-50', 'text-rose-600'],
        'slate' => ['bg-slate-100', 'text-slate-700'],
    ];
    [$bg, $fg] = $tones[$tone] ?? $tones['blue'];
@endphp

<div class="animate-fade-up rounded-2xl {{ $bg }} p-5 transition duration-300 hover:-translate-y-1 hover:shadow-lg"
    style="animation-delay: {{ $delay }}ms">
    <div class="text-sm font-semibold {{ $fg }} opacity-80">{{ $label }}</div>
    <div class="mt-2 text-4xl font-extrabold tracking-tight {{ $fg }}"
        x-data="{ n: 0 }"
        x-init="const t = {{ (int) $value }}; const s = performance.now(); const tick = (now) => { const p = Math.min((now - s) / 700, 1); n = Math.round(t * p); if (p < 1) requestAnimationFrame(tick); }; requestAnimationFrame(tick);"
        x-text="n">{{ (int) $value }}</div>
</div>