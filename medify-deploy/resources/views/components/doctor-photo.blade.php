@props(['doctor', 'size' => 'size-12', 'rounded' => 'rounded-full', 'bg' => 'bg-brand-50', 'float' => false, 'delay' => 0])

<span {{ $attributes->class([$size, $rounded, $bg, 'inline-block shrink-0 overflow-hidden']) }}>
    @if ($doctor->photo_url)
        <img src="{{ $doctor->photo_url }}" alt="{{ $doctor->user->name }}" loading="lazy" class="skeleton h-full w-full object-cover">
    @else
        <x-doctor-avatar :seed="$doctor->id"
            :class="$float ? 'h-full w-full animate-float' : 'h-full w-full'"
            style="animation-delay: -{{ $delay }}s" />
    @endif
</span>
