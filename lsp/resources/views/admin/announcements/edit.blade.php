@extends('layouts.app')

@section('content')
<div class="container py-4">

    <div class="mb-4">
        <h3 class="fw-bold">Edit Pengumuman</h3>
        <p class="text-muted">
            Perbarui pengumuman: {{ $announcement->title }}
        </p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form
                action="{{ route('admin.announcements.update', $announcement->id) }}"
                method="POST"
                enctype="multipart/form-data"
            >
                @method('PUT')

                @include('admin.announcements.partials.form')

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>
                        Perbarui Pengumuman
                    </button>

                    <a href="{{ route('admin.announcements.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection
