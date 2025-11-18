@csrf

<div class="space-y-4">
    <div class="grid gap-4 md:grid-cols-2">
        <div>
            <label class="lw-label">
                Name <span class="text-red-500">*</span>
            </label>
            <input
                type="text"
                name="name"
                value="{{ old('name', $site->name ?? '') }}"
                class="lw-input"
                required
            >
            @error('name')
                <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="lw-label">
                Code <span class="text-red-500">*</span>
            </label>
            <input
                type="text"
                name="code"
                value="{{ old('code', $site->code ?? '') }}"
                class="lw-input"
                required
            >
            <p class="mt-1 lw-meta">
                Must be unique per tenant (e.g. SANTO_DOMINGO_DC).
            </p>
            @error('code')
                <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="grid gap-4 md:grid-cols-3">
        <div>
            <label class="lw-label">
                Location
            </label>
            <select name="location_id" class="lw-input">
                <option value="">— none —</option>
                @foreach ($locations as $location)
                    <option value="{{ $location->id }}"
                        @selected(old('location_id', $site->location_id ?? null) == $location->id)>
                        {{ $location->label }}
                    </option>
                @endforeach
            </select>
            @error('location_id')
                <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="lw-label">
                Kind
            </label>
            <input
                type="text"
                name="kind"
                value="{{ old('kind', $site->kind ?? '') }}"
                class="lw-input"
                placeholder="e.g. POP, HUB, DC"
            >
            @error('kind')
                <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="grid gap-4 md:grid-cols-2">
        <div>
            <label class="lw-label">
                Address line 1
            </label>
            <input
                type="text"
                name="address_line1"
                value="{{ old('address_line1', $site->address_line1 ?? '') }}"
                class="lw-input"
            >
            @error('address_line1')
                <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="lw-label">
                Address line 2
            </label>
            <input
                type="text"
                name="address_line2"
                value="{{ old('address_line2', $site->address_line2 ?? '') }}"
                class="lw-input"
            >
            @error('address_line2')
                <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="grid gap-4 md:grid-cols-3">
        <div>
            <label class="lw-label">
                City
            </label>
            <input
                type="text"
                name="city"
                value="{{ old('city', $site->city ?? '') }}"
                class="lw-input"
            >
            @error('city')
                <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="lw-label">
                Region
            </label>
            <input
                type="text"
                name="region"
                value="{{ old('region', $site->region ?? '') }}"
                class="lw-input"
            >
            @error('region')
                <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="lw-label">
                Postal code
            </label>
            <input
                type="text"
                name="postal_code"
                value="{{ old('postal_code', $site->postal_code ?? '') }}"
                class="lw-input"
            >
            @error('postal_code')
                <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="grid gap-4 md:grid-cols-3">
        <div>
            <label class="lw-label">
                Country (ISO 2)
            </label>
            <input
                type="text"
                name="country"
                value="{{ old('country', $site->country ?? '') }}"
                class="lw-input"
                maxlength="2"
            >
            @error('country')
                <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="lw-label">
                Latitude
            </label>
            <input
                type="text"
                name="latitude"
                value="{{ old('latitude', $site->latitude ?? '') }}"
                class="lw-input"
            >
            @error('latitude')
                <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="lw-label">
                Longitude
            </label>
            <input
                type="text"
                name="longitude"
                value="{{ old('longitude', $site->longitude ?? '') }}"
                class="lw-input"
            >
            @error('longitude')
                <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>
</div>

