@php
    $toasts = [];
    if (session('success')) { $toasts[] = ['type' => 'success', 'text' => session('success')]; }
    if (session('error')) { $toasts[] = ['type' => 'error', 'text' => session('error')]; }
@endphp

<div x-data="{ items: @js($toasts) }"
    class="pointer-events-none fixed inset-x-4 top-4 z-[70] flex flex-col items-end gap-3 sm:left-auto sm:right-6 sm:top-6 sm:w-full sm:max-w-sm"
    role="status" aria-live="polite">
    <template x-for="(t, i) in items" :key="i">
        <div x-data="{ show: false }" x-init="$nextTick(() => show = true); setTimeout(() => show = false, 6000)"
            x-show="show" x-transition:enter="transition duration-300 ease-out" x-transition:enter-start="translate-x-6 opacity-0"
            x-transition:enter-end="translate-x-0 opacity-100" x-transition:leave="transition duration-200 ease-in"
            x-transition:leave-start="opacity-100" x-transition:leave-end="translate-x-6 opacity-0"
            class="pointer-events-auto flex w-full items-start gap-3 rounded-2xl bg-white p-4 shadow-lift ring-1"
            :class="t.type === 'success' ? 'ring-green-200' : 'ring-rose-200'">
            <span class="flex size-9 shrink-0 items-center justify-center rounded-xl"
                :class="t.type === 'success' ? 'bg-green-50 text-green-700' : 'bg-rose-50 text-rose-600'">
                <svg x-show="t.type === 'success'" class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                <svg x-show="t.type !== 'success'" class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.008M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            </span>
            <div class="min-w-0 flex-1 pt-0.5">
                <p class="text-sm font-bold text-slate-900" x-text="t.type === 'success' ? 'Success' : 'Something went wrong'"></p>
                <p class="mt-0.5 text-sm text-slate-600" x-text="t.text"></p>
            </div>
            <button type="button" @click="show = false" aria-label="Dismiss"
                class="flex size-7 items-center justify-center rounded-lg text-slate-400 transition hover:bg-slate-100 hover:text-slate-700">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
        </div>
    </template>
</div>
