@props(['icon' => 'inbox', 'title', 'text' => null])

<div {{ $attributes->class('px-6 py-14 text-center') }}>
    <span class="mx-auto flex size-14 items-center justify-center rounded-2xl bg-brand-50 text-brand-600">
        <x-icon :name="$icon" class="size-7" />
    </span>
    <h3 class="!mb-0 !mt-4 text-base font-extrabold text-slate-900">{{ $title }}</h3>
    @if ($text)<p class="mx-auto !mb-0 !mt-1.5 max-w-sm text-sm text-slate-500">{{ $text }}</p>@endif
    @if (! $slot->isEmpty())<div class="mt-5 flex flex-wrap justify-center gap-2.5">{{ $slot }}</div>@endif
</div>
