@props(['size' => 40, 'text' => true, 'textClass' => 'text-2xl', 'dark' => false])

@php $uid = 'lg'.substr(md5(uniqid('', true)), 0, 6); @endphp

<span {{ $attributes->class('inline-flex items-center gap-2.5') }}>
    <svg width="{{ $size }}" height="{{ $size }}" viewBox="0 0 48 48" fill="none" aria-hidden="true">
        <defs>
            <linearGradient id="{{ $uid }}" x1="0" y1="0" x2="48" y2="48" gradientUnits="userSpaceOnUse">
                <stop stop-color="{{ $dark ? '#8a63e2' : '#7347d1' }}" />
                <stop offset="1" stop-color="{{ $dark ? '#5f36b5' : '#4c2b92' }}" />
            </linearGradient>
        </defs>
        <rect width="48" height="48" rx="14" fill="url(#{{ $uid }})" />
        <path d="M9 29h6l4-13 5 18 5-18 4 13h6" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
        <circle cx="37" cy="11" r="3" fill="#ffd0a8" />
    </svg>
    @if ($text)
        <span class="{{ $textClass }} font-extrabold tracking-tight {{ $dark ? 'text-white' : 'text-slate-900' }}">Medify<span class="{{ $dark ? 'text-brand-300' : 'text-brand-600' }}">.</span></span>
    @endif
</span>
