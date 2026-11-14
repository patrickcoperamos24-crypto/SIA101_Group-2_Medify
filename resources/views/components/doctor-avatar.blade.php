@props(['seed' => 0])

@php
    $skins = ['#f1c9a5', '#e2ac80', '#c88b5f', '#8f5d3d'];
    $hairs = ['#1f2937', '#4a2c1a', '#7a4a22', '#0f172a'];
    $skin = $skins[$seed % 4];
    $hair = $hairs[($seed + 1) % 4];
    $style = $seed % 3;
@endphp

<svg {{ $attributes }} viewBox="0 0 120 120" fill="none" role="img" aria-label="Doctor illustration">
    {{-- white coat --}}
    <path d="M18 120c0-27 19-38 42-38s42 11 42 38z" fill="#fff" stroke="#e2e8f0" stroke-width="2" />
    <path d="M50 83l10 17 10-17" stroke="#4350cc" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
    {{-- stethoscope --}}
    <path d="M42 90c-2 14 8 20 18 20" stroke="#64748b" stroke-width="2.5" stroke-linecap="round" />
    <circle cx="60" cy="110" r="3.5" fill="#64748b" />
    {{-- neck and head --}}
    <rect x="53" y="68" width="14" height="16" rx="6" fill="{{ $skin }}" />
    <circle cx="60" cy="52" r="20" fill="{{ $skin }}" />
    {{-- hair --}}
    @if ($style === 1)
        <path d="M39 56c-4-27 38-36 42-4v22h-7V52c-6-8-22-8-28 0v22h-7z" fill="{{ $hair }}" />
    @else
        <path d="M40 50c0-22 40-22 40 0-6-9-14-12-20-12s-14 3-20 12z" fill="{{ $hair }}" />
        @if ($style === 2)
            <circle cx="60" cy="30" r="8" fill="{{ $hair }}" />
        @endif
    @endif
    {{-- face --}}
    <circle cx="53" cy="54" r="2" fill="#1e293b" />
    <circle cx="67" cy="54" r="2" fill="#1e293b" />
    <path d="M54 61q6 5 12 0" stroke="#1e293b" stroke-width="2" stroke-linecap="round" />
    <circle cx="48" cy="60" r="3" fill="#f9a8a8" fill-opacity=".45" />
    <circle cx="72" cy="60" r="3" fill="#f9a8a8" fill-opacity=".45" />
</svg>