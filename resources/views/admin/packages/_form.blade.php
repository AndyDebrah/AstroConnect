{{-- Shared form fields for create & edit --}}

<div class="form-group">
    <label for="name" class="form-label">Package Name</label>
    <input
        type="text"
        id="name"
        name="name"
        class="form-input {{ $errors->has('name') ? 'is-invalid' : '' }}"
        value="{{ old('name', $package->name ?? '') }}"
        placeholder="e.g. 1 Day Plan"
        required
    >
    @error('name') <span class="form-error">{{ $message }}</span> @enderror
</div>

<div class="form-row">
    <div class="form-group">
        <label for="duration" class="form-label">Duration</label>
        <select id="duration" name="duration" class="form-input {{ $errors->has('duration') ? 'is-invalid' : '' }}" required>
            <option value="">— Select duration —</option>
            @foreach (['1 Hour','3 Hours','5 Hours','1 Day','3 Days','1 Week','2 Weeks','1 Month'] as $d)
                <option value="{{ $d }}" {{ old('duration', $package->duration ?? '') === $d ? 'selected' : '' }}>
                    {{ $d }}
                </option>
            @endforeach
        </select>
        @error('duration') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label for="price" class="form-label">Price (GHS)</label>
        <input
            type="number"
            id="price"
            name="price"
            class="form-input {{ $errors->has('price') ? 'is-invalid' : '' }}"
            value="{{ old('price', $package->price ?? '') }}"
            placeholder="0.00"
            step="0.01"
            min="0.01"
            required
        >
        @error('price') <span class="form-error">{{ $message }}</span> @enderror
    </div>
</div>

<div class="form-group">
    <label for="description" class="form-label">Description <span class="form-optional">(optional)</span></label>
    <textarea
        id="description"
        name="description"
        class="form-input form-textarea {{ $errors->has('description') ? 'is-invalid' : '' }}"
        rows="3"
        placeholder="Short description shown on the package card"
    >{{ old('description', $package->description ?? '') }}</textarea>
    @error('description') <span class="form-error">{{ $message }}</span> @enderror
</div>

<div class="form-group form-check-group">
    <label class="form-check">
        <input
            type="checkbox"
            name="is_active"
            value="1"
            {{ old('is_active', $package->is_active ?? true) ? 'checked' : '' }}
        >
        <span>Active (visible to users)</span>
    </label>
</div>
