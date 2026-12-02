
@extends('layouts.app')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Data Lapangan Futsal</h3>
            <p class="text-muted mb-0">Kelola data lapangan futsal.</p>
        </div>

        <a href="{{ route('admin.fields.create') }}"
           class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>
            Tambah Lapangan
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="60">No.</th>
                            <th width="110">Gambar</th>
                            <th>Nama Lapangan</th>
                            <th>Jenis Rumput</th>
                            <th>Harga / Jam</th>
                            <th>Status</th>
                            <th width="220">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($fields as $field)
                            <tr>
                                <td>
                                    {{ $fields->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    @if ($field->image)
                                        <img
                                            src="{{ asset('storage/' . $field->image) }}"
                                            alt="{{ $field->field_name }}"
                                            class="rounded"
                                            style="width: 85px; height: 60px; object-fit: cover;"
                                        >
                                    @else
                                        <div class="bg-light rounded d-flex
                                                    align-items-center justify-content-center"
                                             style="width: 85px; height: 60px;">
                                            <i class="bi bi-image text-muted fs-3"></i>
                                        </div>
                                    @endif
                                </td>

                                <td>
                                    <strong>{{ $field->field_name }}</strong>
                                    <div class="text-muted small">
                                        {{ Str::limit($field->description, 60) }}
                                    </div>
                                </td>

                                {{-- Jenis Rumput --}}
                                <td>
                                    @if ($field->jenis_rumput == 'sintetis')
                                        <span class="badge bg-success">Sintetis</span>
                                    @elseif ($field->jenis_rumput == 'vinyl')
                                        <span class="badge bg-primary">Vinyl</span>
                                    @elseif ($field->jenis_rumput == 'interlock')
                                        <span class="badge bg-warning text-dark">Interlock</span>
                                    @else
                                        <span class="badge bg-secondary">Belum ditentukan</span>
                                    @endif
                                </td>

                                <td>
                                    Rp {{ number_format($field->price_per_hour, 0, ',', '.') }}
                                </td>

                                <td>
                                    @if ($field->is_active)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Tidak Aktif</span>
                                    @endif
                                </td>

                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('admin.fields.show', $field->id) }}"
                                           class="btn btn-sm btn-info text-white"
                                           title="Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>

                                        <a href="{{ route('admin.fields.edit', $field->id) }}"
                                           class="btn btn-sm btn-warning"
                                           title="Edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <form action="{{ route('admin.fields.destroy', $field->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus lapangan ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-danger"
                                                    title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    Belum ada data lapangan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $fields->links() }}
            </div>

        </div>
    </div>

</div>
@endsection
