@csrf

<div class="mb-3">
    <label for="title" class="form-label">
        Judul Pengumuman <span class="text-danger">*</span>
    </label>

    <input
        type="text"
        name="title"
        id="title"
        class="form-control @error('title') is-invalid @enderror"
        value="{{ old('title', $announcement->title ?? '') }}"
        placeholder="Masukkan judul pengumuman"
        required
    >

    @error('title')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="content" class="form-label">
        Isi Pengumuman <span class="text-danger">*</span>
    </label>

    <textarea
        name="content"
        id="content"
        rows="7"
        class="form-control @error('content') is-invalid @enderror"
        placeholder="Tuliskan isi pengumuman..."
        required
    >{{ old('content', $announcement->content ?? '') }}</textarea>

    @error('content')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-4">
    <label for="image" class="form-label">Gambar Pengumuman</label>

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

    @if (isset($announcement) && $announcement->image)
        <div class="mt-3">
            <p class="mb-2">Gambar saat ini:</p>

            <img
                src="{{ asset('storage/' . $announcement->image) }}"
                alt="{{ $announcement->title }}"
                class="img-thumbnail"
                style="max-width: 250px;"
            >
        </div>
    @endif
</div>
