@csrf

<div class="mb-3">
    <label for="field_name" class="form-label">
        Nama Lapangan <span class="text-danger">*</span>
    </label>

    <input
        type="text"
        name="field_name"
        id="field_name"
        class="form-control @error('field_name') is-invalid @enderror"
        value="{{ old('field_name', $field->field_name ?? '') }}"
        placeholder="Contoh: Lapangan Futsal A"
        required
    >

    @error('field_name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>


<!-- Jenis Rumput -->
<div class="mb-3">
    <label for="jenis_rumput" class="form-label">
        Jenis Rumput
    </label>

    <select
    name="jenis_rumput"
    id="jenis_rumput"
    class="form-select"
    required
>
    <option value="">-- Pilih Jenis Rumput --</option>

    <option value="sintetis"
        {{ old('jenis_rumput', $field->jenis_rumput ?? '') == 'sintetis' ? 'selected' : '' }}>
        Sintetis
    </option>

    <option value="vinyl"
        {{ old('jenis_rumput', $field->jenis_rumput ?? '') == 'vinyl' ? 'selected' : '' }}>
        Vinyl
    </option>

    <option value="interlock"
        {{ old('jenis_rumput', $field->jenis_rumput ?? '') == 'interlock' ? 'selected' : '' }}>
        Interlock
    </option>
</select>

    @error('jenis_rumput')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
</div>

<div class="mb-3">
    <label for="description" class="form-label">
        Deskripsi
    </label>

    <textarea
        name="description"
        id="description"
        rows="4"
        class="form-control @error('description') is-invalid @enderror"
        placeholder="Masukkan deskripsi lapangan..."
    >{{ old('description', $field->description ?? '') }}</textarea>

    @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="price_per_hour" class="form-label">
        Harga Per Jam (Rp) <span class="text-danger">*</span>
    </label>

    <input
        type="number"
        name="price_per_hour"
        id="price_per_hour"
        class="form-control @error('price_per_hour') is-invalid @enderror"
        value="{{ old('price_per_hour', $field->price_per_hour ?? '') }}"
        min="0"
        step="0.01"
        placeholder="Contoh: 150000"
        required
    >

    @error('price_per_hour')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="image" class="form-label">
        Gambar Lapangan
    </label>

    <input
        type="file"
        name="image"
        id="image"
        class="form-control @error('image') is-invalid @enderror"
        accept=".jpg,.jpeg,.png,.webp"
    >

    <div class="form-text">
        Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
    </div>

    @error('image')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    @if (isset($field) && $field->image)
        <div class="mt-3">
            <p class="mb-2">Gambar saat ini:</p>
            <img
                src="{{ asset('storage/' . $field->image) }}"
                alt="{{ $field->field_name }}"
                class="img-thumbnail"
                style="max-width: 250px;"
            >
        </div>
    @endif
</div>

<div class="mb-4">
    <label for="is_active" class="form-label">
        Status Lapangan <span class="text-danger">*</span>
    </label>

    <select
        name="is_active"
        id="is_active"
        class="form-select @error('is_active') is-invalid @enderror"
        required
    >
        <option value="1"
            {{ (string) old('is_active', isset($field) ? (int) $field->is_active : 1) === '1' ? 'selected' : '' }}>
            Aktif
        </option>

        <option value="0"
            {{ (string) old('is_active', isset($field) ? (int) $field->is_active : 1) === '0' ? 'selected' : '' }}>
            Tidak Aktif
        </option>
    </select>

    @error('is_active')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
