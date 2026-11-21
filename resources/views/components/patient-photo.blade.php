@props(['patient' => null, 'size' => 'size-12', 'rounded' => 'rounded-full', 'text' => 'text-sm'])

@php $name = $patient?->user?->name ?? '?'; @endphp

<span {{ $attributes->class([$size, $rounded, $text, 'inline-flex shrink-0 items-center justify-center overflow-hidden bg-brand-100 font-bold text-brand-700']) }}>
    @if ($patient?->photo_url)
        <img src="{{ $patient->photo_url }}" alt="{{ $name }}" loading="lazy" class="skeleton h-full w-full object-cover">
    @else
        {{ strtoupper(substr($name, 0, 1)) }}
    @endif
</span>