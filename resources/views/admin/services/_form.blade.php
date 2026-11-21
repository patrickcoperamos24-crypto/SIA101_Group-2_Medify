@php
    /** @var \App\Models\Service|null $s */
    $s = $service ?? null;
@endphp
<div class="space-y-8">
    <div>
        <h2 class="text-lg font-extrabold text-slate-900">Service details</h2>
        <p class="mb-4 text-sm text-slate-500">The name and price patients see when booking.</p>
        <div class="grid gap-4 sm:grid-cols-[minmax(0,1fr)_12rem]">
            <div>
                <label for="service_name" class="field-label">Service name</label>
                <input id="service_name" name="service_name" value="{{ old('service_name', $s?->service_name) }}" required class="field" @error('service_name') aria-invalid="true" @enderror>
            </div>
            <div>
                <label for="price" class="field-label">Price</label>
                <div class="relative">
                    <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-sm font-bold text-slate-400">₱</span>
                    <input id="price" type="number" step="0.01" min="0" name="price" value="{{ old('price', $s?->price) }}" required class="field !pl-9" @error('price') aria-invalid="true" @enderror>
                </div>
            </div>
        </div>

        <label class="mt-5 flex cursor-pointer items-center justify-between gap-4 rounded-2xl bg-slate-50 p-4 ring-1 ring-slate-200 transition hover:bg-brand-50/50">
            <span>
                <span class="block text-sm font-bold text-slate-900">Active</span>
                <span class="block text-xs text-slate-500">Mark whether this service is currently offered.</span>
            </span>
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $s?->is_active ?? true)) class="size-5 accent-brand-700">
        </label>
    </div>

    <div class="flex flex-wrap items-center justify-end gap-3 border-t border-slate-100 pt-6">
        <a href="{{ route('admin.services.index') }}" class="btn btn-outline">Back</a>
        <button class="btn btn-primary btn-lg">Save</button>
    </div>
</div>
