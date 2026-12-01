@extends('layouts.app')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Detail Pengumuman</h3>
            <p class="text-muted mb-0">Informasi lengkap pengumuman.</p>
        </div>

        <a href="{{ route('admin.announcements.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            @if ($announcement->image)
                <div class="mb-4">
                    <img
                        src="{{ asset('storage/' . $announcement->image) }}"
                        alt="{{ $announcement->title }}"
                        class="img-fluid rounded"
                        style="max-height: 400px; width: 100%; object-fit: cover;"
                    >
                </div>
            @endif

            <h3 class="fw-bold">{{ $announcement->title }}</h3>

            <div class="text-muted small mb-4">
                <i class="bi bi-person-circle me-1"></i>
                {{ $announcement->admin->name ?? 'Admin' }}

                <span class="mx-2">|</span>

                <i class="bi bi-calendar me-1"></i>
                {{ $announcement->created_at->format('d F Y, H:i') }}
            </div>

            <hr>

            <div style="white-space: pre-line; line-height: 1.8;">
                {{ $announcement->content }}
            </div>

            <hr>

            <div class="d-flex gap-2">
                <a href="{{ route('admin.announcements.edit', $announcement->id) }}"
                   class="btn btn-warning">
                    <i class="bi bi-pencil-square me-1"></i>
                    Edit Pengumuman
                </a>

                <a href="{{ route('admin.announcements.index') }}"
                   class="btn btn-secondary">
                    Kembali ke Daftar
                </a>
            </div>

        </div>
    </div>
</div>
@endsection
