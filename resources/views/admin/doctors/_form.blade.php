@php
    /** @var \App\Models\Doctor|null $d */
    $d = $doctor ?? null;
@endphp
<div class="space-y-8">
    <div>
        <h2 class="text-lg font-extrabold text-slate-900">Account</h2>
        <p class="mb-4 text-sm text-slate-500">How the doctor signs in to Medify.</p>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="name" class="field-label">Name</label>
                <input id="name" name="name" value="{{ old('name', $d?->user->name) }}" required class="field" @error('name') aria-invalid="true" @enderror>
            </div>
            <div>
                <label for="email" class="field-label">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email', $d?->user->email) }}" required class="field" @error('email') aria-invalid="true" @enderror>
            </div>
            <div class="sm:col-span-2">
                <label for="password" class="field-label">Password {{ $d ? '(leave blank to keep)' : '' }}</label>
                <input id="password" type="password" name="password" {{ $d ? '' : 'required' }} class="field" @error('password') aria-invalid="true" @enderror>
            </div>
        </div>
    </div>

    <div class="border-t border-slate-100 pt-8">
        <h2 class="text-lg font-extrabold text-slate-900">Professional details</h2>
        <p class="mb-4 text-sm text-slate-500">Shown to patients when they choose a doctor.</p>
        <div>
            <label for="specialization" class="field-label">Specialization</label>
            <input id="specialization" name="specialization" value="{{ old('specialization', $d?->specialization) }}" required class="field" @error('specialization') aria-invalid="true" @enderror>
        </div>

        @if ($d)
            <label class="mt-5 flex cursor-pointer items-center justify-between gap-4 rounded-2xl bg-slate-50 p-4 ring-1 ring-slate-200 transition hover:bg-brand-50/50">
                <span>
                    <span class="block text-sm font-bold text-slate-900">Active</span>
                    <span class="block text-xs text-slate-500">Turn off to mark this doctor as inactive.</span>
                </span>
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $d->is_active)) class="size-5 accent-brand-700">
            </label>
        @endif
    </div>

    <div class="flex flex-wrap items-center justify-end gap-3 border-t border-slate-100 pt-6">
        <a href="{{ route('admin.doctors.index') }}" class="btn btn-outline">Back</a>
        <button class="btn btn-primary btn-lg">Save</button>
    </div>
</div>
