@php
    /** @var \App\Models\Doctor|null $d */
    $d = $doctor ?? null;
@endphp
<p><label>Name <input name="name" value="{{ old('name', $d?->user->name) }}" required></label></p>
<p><label>Email <input type="email" name="email" value="{{ old('email', $d?->user->email) }}" required></label></p>
<p><label>Specialization <input name="specialization" value="{{ old('specialization', $d?->specialization) }}" required></label></p>
<p>
    <label>Password {{ $d ? '(leave blank to keep)' : '' }}
        <input type="password" name="password" {{ $d ? '' : 'required' }}>
    </label>
</p>
@if ($d)
    <p><label><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $d->is_active))> Active</label></p>
@endif
<button>Save</button>
<a href="{{ route('admin.doctors.index') }}">Back</a>