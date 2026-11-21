{{-- Page title block. Slot = action buttons shown on the right. --}}
@props(['title', 'subtitle' => null, 'eyebrow' => null, 'back' => null, 'backLabel' => 'Back'])

<div {{ $attributes->class('mb-6') }}>
    @if ($back)
        <a href="{{ $back }}" class="link-arrow mb-3 !no-underline"><x-icon name="arrow-left" class="size-4" /> {{ $backLabel }}</a>
    @endif
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div class="min-w-0">
            @if ($eyebrow)<p class="eyebrow mb-1.5">{{ $eyebrow }}</p>@endif
            <h1 class="page-title !mb-0">{{ $title }}</h1>
            @if ($subtitle)<p class="page-sub !my-0 mt-1.5 max-w-2xl">{{ $subtitle }}</p>@endif
        </div>
        @if (! $slot->isEmpty())
            <div class="flex flex-wrap items-center gap-2.5">{{ $slot }}</div>
        @endif
    </div>
</div>
