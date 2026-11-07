@php
    /** @var \App\Models\Service|null $s */
    $s = $service ?? null;
@endphp
<p><label>Service name <input name="service_name" value="{{ old('service_name', $s?->service_name) }}" required></label></p>
<p><label>Price <input type="number" step="0.01" min="0" name="price" value="{{ old('price', $s?->price) }}" required></label></p>
<p><label><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $s?->is_active ?? true))> Active</label></p>
<button>Save</button>
<a href="{{ route('admin.services.index') }}">Back</a>