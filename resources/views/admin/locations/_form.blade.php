@csrf

<div class="space-y-4">
    <div class="grid gap-4 md:grid-cols-2">
        <div>
            <label class="lw-label">
                Label <span class="text-red-500">*</span>
            </label>
            <input
                type="text"
                name="label"
                value="{{ old('label', $location->label ?? '') }}"
                class="lw-input"
                required
            >
            @error('label')
                <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="lw-label">
                Type
            </label>
            <input
                type="text"
                name="type"
                value="{{ old('type', $location->type ?? '') }}"
                class="lw-input"
                placeholder="e.g. city, site-area, region"
            >
            @error('type')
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
                value="{{ old('address_line1', $location->address_line1 ?? '') }}"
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
                value="{{ old('address_line2', $location->address_line2 ?? '') }}"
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
                value="{{ old('city', $location->city ?? '') }}"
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
                value="{{ old('region', $location->region ?? '') }}"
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
                value="{{ old('postal_code', $location->postal_code ?? '') }}"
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
                value="{{ old('country', $location->country ?? '') }}"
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
                value="{{ old('latitude', $location->latitude ?? '') }}"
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
                value="{{ old('longitude', $location->longitude ?? '') }}"
                class="lw-input"
            >
            @error('longitude')
                <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>
</div>

