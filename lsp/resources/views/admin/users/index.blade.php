@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h3 class="mb-4">Verifikasi Pendaftaran Customer</h3>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>No.</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td>{{ $users->firstItem() + $loop->index }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                @if($user->registration_status === 'pending')
                                    <span class="badge bg-warning text-dark">Menunggu</span>
                                @elseif($user->registration_status === 'approved')
                                    <span class="badge bg-success">Disetujui</span>
                                @else
                                    <span class="badge bg-danger">Ditolak</span>
                                @endif
                            </td>
                            <td>
                                @if($user->registration_status === 'pending')
                                    <div class="d-flex gap-2">
                                        <form method="POST"
                                            action="{{ route('admin.users.updateStatus', $user->id) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden"
                                                name="registration_status"
                                                value="approved">

                                            <button class="btn btn-success btn-sm"
                                                onclick="return confirm('Setujui pendaftaran ini?')">
                                                Setujui
                                            </button>
                                        </form>

                                        <form method="POST"
                                            action="{{ route('admin.users.updateStatus', $user->id) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden"
                                                name="registration_status"
                                                value="rejected">

                                            <button class="btn btn-danger btn-sm"
                                                onclick="return confirm('Tolak pendaftaran ini?')">
                                                Tolak
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <span class="text-muted">Sudah diproses</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">
                                Belum ada pendaftaran Customer.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{ $users->links() }}
        </div>
    </div>
</div>
@endsection