@props(['label', 'value', 'tone' => 'blue', 'delay' => 0, 'icon' => null])

@php
    $tones = [
        'blue' => ['bg-brand-50 ring-brand-100', 'text-brand-700', 'calendar'],
        'amber' => ['bg-amber-50 ring-amber-100', 'text-amber-700', 'clock'],
        'green' => ['bg-green-50 ring-green-100', 'text-green-700', 'check-circle'],
        'rose' => ['bg-rose-50 ring-rose-100', 'text-rose-600', 'document'],
        'slate' => ['bg-slate-100 ring-slate-200', 'text-slate-700', 'users'],
    ];
    [$bg, $fg, $defaultIcon] = $tones[$tone] ?? $tones['blue'];
@endphp

<div class="animate-fade-up group relative overflow-hidden rounded-3xl {{ $bg }} p-5 ring-1 transition duration-300 hover:-translate-y-1 hover:shadow-lift"
    style="animation-delay: {{ $delay }}ms">
    <div class="flex items-start justify-between gap-3">
        <div class="text-sm font-semibold {{ $fg }} opacity-90">{{ $label }}</div>
        <span class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-white/80 {{ $fg }} shadow-xs transition duration-300 group-hover:scale-110">
            <x-icon :name="$icon ?? $defaultIcon" class="size-5" />
        </span>
    </div>
    <div class="mt-3 text-4xl font-extrabold tracking-tight {{ $fg }}"
        x-data="{ n: 0 }"
        x-init="const t = {{ (int) $value }}; const s = performance.now(); const tick = (now) => { const p = Math.min((now - s) / 700, 1); n = Math.round(t * p); if (p < 1) requestAnimationFrame(tick); }; requestAnimationFrame(tick);"
        x-text="n">{{ (int) $value }}</div>
    <span class="pointer-events-none absolute -bottom-6 -right-6 size-24 rounded-full bg-white/40"></span>
</div>
