@props(['size' => 40, 'text' => true, 'textClass' => 'text-2xl'])

<span {{ $attributes->class('inline-flex items-center gap-2.5') }}>
    <svg width="{{ $size }}" height="{{ $size }}" viewBox="0 0 48 48" fill="none" aria-hidden="true">
        <defs>
            <linearGradient id="medify-mark" x1="6" y1="4" x2="42" y2="44" gradientUnits="userSpaceOnUse">
                <stop stop-color="#6674f0" />
                <stop offset="1" stop-color="#3640b0" />
            </linearGradient>
        </defs>
        <rect width="48" height="48" rx="14" fill="url(#medify-mark)" />
        <path d="M9 29h6l4-13 5 18 5-18 4 13h6" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
        <circle cx="37" cy="11" r="3" fill="#fff" fill-opacity=".85" />
    </svg>
    @if ($text)
        <span class="{{ $textClass }} font-extrabold tracking-tight text-slate-900">Medify<span class="text-blue-700">.</span></span>
    @endif
</span>