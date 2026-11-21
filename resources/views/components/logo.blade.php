@props(['size' => 40, 'text' => true, 'textClass' => 'text-2xl', 'light' => false])

<span {{ $attributes->class('inline-flex items-center gap-2.5') }}>
    <svg width="{{ $size }}" height="{{ $size }}" viewBox="0 0 48 48" fill="none" aria-hidden="true">
        <rect width="48" height="48" rx="14" fill="#4350cc" />
        <path d="M9 29h6l4-13 5 18 5-18 4 13h6" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
        <circle cx="37" cy="11" r="3" fill="#fff" fill-opacity=".85" />
    </svg>
    @if ($text)
        <span class="{{ $textClass }} font-extrabold tracking-tight {{ $light ? 'text-white' : 'text-slate-900' }}">Medify<span class="{{ $light ? 'text-orange-400' : 'text-blue-700' }}">.</span></span>
    @endif
</span>