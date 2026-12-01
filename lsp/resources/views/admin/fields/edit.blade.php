@extends('layouts.app')

@section('content')
<div class="container py-4">

    <div class="mb-4">
        <h3 class="fw-bold">Edit Lapangan</h3>
        <p class="text-muted">
            Perbarui informasi {{ $field->field_name }}.
        </p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('admin.fields.update', $field->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @method('PUT')

                @include('admin.fields.partials.form')

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>
                        Perbarui Lapangan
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
