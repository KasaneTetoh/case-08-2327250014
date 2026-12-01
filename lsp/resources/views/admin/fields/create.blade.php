@extends('layouts.app')

@section('content')
<div class="container py-4">

    <div class="mb-4">
        <h3 class="fw-bold">Tambah Lapangan</h3>
        <p class="text-muted">Masukkan informasi lapangan futsal baru.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('admin.fields.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @include('admin.fields.partials.form')

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>
                        Simpan Lapangan
                    </button>

                    <a href="{{ route('admin.fields.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection
