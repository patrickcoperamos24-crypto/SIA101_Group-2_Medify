{{-- Shared dark-purple sidebar. Expects `open` and `collapsed` in the parent Alpine scope (the <body>). --}}
@props(['nav', 'portal', 'home', 'user', 'badges' => []])

<div x-cloak x-show="open" x-transition.opacity.duration.200ms @click="open = false"
    class="fixed inset-0 z-40 bg-brand-950/50 backdrop-blur-sm lg:hidden"></div>

<aside id="sidebar" aria-label="Sidebar"
    :class="[open ? 'translate-x-0' : '-translate-x-full', collapsed ? 'lg:w-[5.5rem]' : 'lg:w-64']"
    class="fixed inset-y-0 left-0 z-50 flex w-72 flex-col overflow-hidden bg-linear-to-b from-brand-900 to-brand-950 text-brand-100 shadow-2xl transition-[transform,width] duration-300 ease-out lg:inset-y-4 lg:left-4 lg:translate-x-0 lg:rounded-[1.75rem]">

    <span class="pointer-events-none absolute -right-16 -top-16 size-48 rounded-full bg-brand-500/20 blur-2xl"></span>
    <span class="pointer-events-none absolute -bottom-20 -left-16 size-56 rounded-full bg-brand-600/20 blur-3xl"></span>

    {{-- Brand --}}
    <div class="relative flex items-center justify-between gap-2 px-5 pb-4 pt-6">
        <a href="{{ $home }}" class="flex min-w-0 items-center gap-3" aria-label="Medify home">
            <x-logo :size="40" :text="false" :dark="true" />
            <span class="min-w-0" :class="collapsed ? 'lg:hidden' : ''">
                <span class="block text-xl font-extrabold leading-tight tracking-tight text-white">Medify</span>
                <span class="block truncate text-[11px] font-semibold uppercase tracking-[0.14em] text-brand-300">{{ $portal }}</span>
            </span>
        </a>
        <button type="button" @click="open = false" aria-label="Close menu"
            class="flex size-9 items-center justify-center rounded-xl text-brand-200 transition hover:bg-white/10 lg:hidden">
            <x-icon name="x" />
        </button>
    </div>

    {{-- Navigation --}}
    <nav class="relative flex-1 space-y-1 overflow-y-auto px-3 py-2" aria-label="Main">
        @foreach ($nav as [$label, $route, $pattern, $icon])
            @php $active = request()->routeIs($pattern); @endphp
            <a href="{{ route($route) }}" @click="open = false" title="{{ $label }}"
                @class([
                    'group relative flex items-center gap-3 rounded-2xl px-3.5 py-3 text-sm font-semibold transition duration-200',
                    'bg-white/15 text-white shadow-inner shadow-white/5' => $active,
                    'text-brand-200 hover:bg-white/8 hover:text-white' => ! $active,
                ])
                :class="collapsed ? 'lg:justify-center lg:px-0' : ''"
                @if ($active) aria-current="page" @endif>
                @if ($active)
                    <span class="absolute inset-y-2 left-0 w-1 rounded-r-full bg-brand-300"></span>
                @endif
                <x-icon :name="$icon" class="size-5 transition duration-200 group-hover:scale-110" />
                <span class="truncate" :class="collapsed ? 'lg:hidden' : ''">{{ $label }}</span>
                @if (($badges[$route] ?? 0) > 0)
                    <span class="ml-auto rounded-full bg-amber-200 px-2 py-0.5 text-xs font-bold text-amber-800"
                        :class="collapsed ? 'lg:absolute lg:right-2 lg:top-1.5 lg:ml-0 lg:px-1.5 lg:py-0 lg:text-[10px]' : ''">{{ $badges[$route] }}</span>
                @endif
            </a>
        @endforeach
    </nav>

    <div class="relative px-3" :class="collapsed ? 'lg:hidden' : ''">
        {{ $slot }}
    </div>

    {{-- Collapse toggle (desktop) --}}
    <button type="button" @click="collapsed = !collapsed; try { localStorage.setItem('medify.sidebar', collapsed ? '1' : '0') } catch (e) {}"
        class="relative mx-3 mt-2 hidden items-center gap-3 rounded-2xl px-3.5 py-2.5 text-xs font-semibold text-brand-300 transition hover:bg-white/8 hover:text-white lg:flex"
        :class="collapsed ? 'lg:justify-center lg:px-0' : ''" :aria-label="collapsed ? 'Expand sidebar' : 'Collapse sidebar'">
        <x-icon name="panel" class="size-5" />
        <span :class="collapsed ? 'lg:hidden' : ''">Collapse</span>
    </button>

    {{-- User --}}
    <div class="relative m-3 flex items-center gap-3 rounded-2xl bg-black/20 p-3 ring-1 ring-white/10"
        :class="collapsed ? 'lg:flex-col lg:p-2' : ''">
        @if ($user->role === 'patient' && $user->patient)
            <x-patient-photo :patient="$user->patient" size="size-10" rounded="rounded-xl" />
        @elseif ($user->role === 'doctor' && $user->doctor)
            <x-doctor-photo :doctor="$user->doctor" size="size-10" rounded="rounded-xl" />
        @else
            <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-linear-to-br from-brand-400 to-brand-600 text-sm font-extrabold text-white">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </span>
        @endif
        <div class="min-w-0 flex-1" :class="collapsed ? 'lg:hidden' : ''">
            <p class="truncate text-sm font-bold text-white">{{ $user->name }}</p>
            <p class="truncate text-xs text-brand-300">{{ ucfirst($user->role) }}</p>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" aria-label="Log out" title="Log out"
                class="flex size-9 items-center justify-center rounded-xl text-brand-200 transition hover:bg-white/10 hover:text-white active:scale-95">
                <x-icon name="logout" />
            </button>
        </form>
    </div>
</aside>
