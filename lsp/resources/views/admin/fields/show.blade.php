@extends('layouts.app')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Detail Lapangan</h3>
            <p class="text-muted mb-0">Informasi lengkap lapangan futsal.</p>
        </div>

        <a href="{{ route('admin.fields.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <div class="row g-4">

                <div class="col-md-5">
                    @if ($field->image)
                        <img
                            src="{{ asset('storage/' . $field->image) }}"
                            alt="{{ $field->field_name }}"
                            class="img-fluid rounded shadow-sm w-100"
                        >
                    @else
                        <div class="bg-light rounded d-flex
                                    align-items-center justify-content-center"
                             style="height: 250px;">
                            <i class="bi bi-image text-muted display-3"></i>
                        </div>
                    @endif
                </div>

                <div class="col-md-7">
                    <h4 class="fw-bold">{{ $field->field_name }}</h4>

                    <hr>

                    <p class="text-muted mb-1">Harga Per Jam</p>
                    <h4 class="text-primary fw-bold">
                        Rp {{ number_format($field->price_per_hour, 0, ',', '.') }}
                    </h4>

                    <p class="text-muted mb-1 mt-4">Status</p>

                    @if ($field->is_active)
                        <span class="badge bg-success fs-6">Aktif</span>
                    @else
                        <span class="badge bg-secondary fs-6">Tidak Aktif</span>
                    @endif

                    <div class="mt-4">
                        <p class="text-muted mb-1">Deskripsi</p>
                        <p>
                            {{ $field->description ?: 'Belum ada deskripsi.' }}
                        </p>
                    </div>

                    <hr>

                    <p class="small text-muted">
                        Dibuat: {{ $field->created_at->format('d-m-Y H:i') }}
                    </p>

                    <p class="small text-muted">
                        Terakhir diperbarui:
                        {{ $field->updated_at->format('d-m-Y H:i') }}
                    </p>

                    <a href="{{ route('admin.fields.edit', $field->id) }}"
                       class="btn btn-warning mt-2">
                        <i class="bi bi-pencil-square me-1"></i>
                        Edit Lapangan
                    </a>
                </div>

            </div>

        </div>
    </div>

</div>
@endsection
