{{-- Styled replacement for the browser confirm() dialog. Wired up in resources/js/app.js. --}}
<div x-data x-cloak x-show="$store.confirm.open" @keydown.escape.window="$store.confirm.close()"
    class="fixed inset-0 z-[80] flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="confirm-title">
    <div x-show="$store.confirm.open" x-transition.opacity.duration.200ms @click="$store.confirm.close()"
        class="absolute inset-0 bg-brand-950/50 backdrop-blur-sm"></div>

    <div x-show="$store.confirm.open"
        x-transition:enter="transition duration-200 ease-out" x-transition:enter-start="scale-95 opacity-0" x-transition:enter-end="scale-100 opacity-100"
        x-transition:leave="transition duration-150 ease-in" x-transition:leave-start="scale-100 opacity-100" x-transition:leave-end="scale-95 opacity-0"
        class="relative w-full max-w-sm rounded-3xl bg-white p-6 text-center shadow-lift">
        <span class="mx-auto flex size-14 items-center justify-center rounded-2xl bg-rose-50 text-rose-600">
            <x-icon name="warning" class="size-7" />
        </span>
        <h2 id="confirm-title" class="mt-4 text-lg font-extrabold text-slate-900">Please confirm</h2>
        <p class="mt-2 text-sm leading-relaxed text-slate-500" x-text="$store.confirm.message"></p>
        <div class="mt-6 grid grid-cols-2 gap-3">
            <button type="button" @click="$store.confirm.close()" class="btn btn-outline">Go back</button>
            <button type="button" x-ref="ok" @click="$store.confirm.accept()" class="btn btn-primary">Yes, continue</button>
        </div>
    </div>
</div>
