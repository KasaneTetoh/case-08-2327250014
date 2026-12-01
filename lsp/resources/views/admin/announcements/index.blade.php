@extends('layouts.app')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Data Pengumuman</h3>
            <p class="text-muted mb-0">Kelola pengumuman untuk pelanggan.</p>
        </div>

        <a href="{{ route('admin.announcements.create') }}"
           class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>
            Tambah Pengumuman
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="60">No.</th>
                            <th width="120">Gambar</th>
                            <th>Judul</th>
                            <th>Admin</th>
                            <th>Tanggal</th>
                            <th width="190">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($announcements as $announcement)
                            <tr>
                                <td>
                                    {{ $announcements->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    @if ($announcement->image)
                                        <img
                                            src="{{ asset('storage/' . $announcement->image) }}"
                                            alt="{{ $announcement->title }}"
                                            class="rounded"
                                            style="width: 90px; height: 60px; object-fit: cover;"
                                        >
                                    @else
                                        <div class="bg-light rounded d-flex
                                                    align-items-center justify-content-center"
                                             style="width: 90px; height: 60px;">
                                            <i class="bi bi-image text-muted fs-3"></i>
                                        </div>
                                    @endif
                                </td>

                                <td>
                                    <strong>{{ $announcement->title }}</strong>
                                    <div class="small text-muted">
                                        {{ Str::limit($announcement->content, 65) }}
                                    </div>
                                </td>

                                <td>
                                    {{ $announcement->admin->name ?? 'Admin' }}
                                </td>

                                <td>
                                    {{ $announcement->created_at->format('d-m-Y') }}
                                </td>

                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('admin.announcements.show', $announcement->id) }}"
                                           class="btn btn-sm btn-info text-white"
                                           title="Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>

                                        <a href="{{ route('admin.announcements.edit', $announcement->id) }}"
                                           class="btn btn-sm btn-warning"
                                           title="Edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <form
                                            action="{{ route('admin.announcements.destroy', $announcement->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus pengumuman ini?')"
                                        >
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
                                <td colspan="6"
                                    class="text-center text-muted py-4">
                                    Belum ada pengumuman.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $announcements->links() }}
            </div>

        </div>
    </div>
</div>
@endsection
