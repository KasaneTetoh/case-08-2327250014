@extends('layouts.app')

@section('content')
<div class="container py-4">

    <div class="mb-4">
        <h3 class="fw-bold mb-1">Data Pembayaran Pelanggan</h3>
        <p class="text-muted mb-0">
            Periksa dan verifikasi bukti pembayaran pelanggan.
        </p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Pelanggan</th>
                            <th>Lapangan</th>
                            <th>Metode</th>
                            <th>Nominal</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($payments as $payment)
                            <tr>
                                <td>
                                    {{ $payments->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    <strong>
                                        {{ $payment->booking->user->name ?? '-' }}
                                    </strong>
                                    <div class="small text-muted">
                                        {{ $payment->booking->user->email ?? '' }}
                                    </div>
                                </td>

                                <td>
                                    {{ $payment->booking->field->field_name ?? '-' }}
                                </td>

                                <td>
                                    {{ $payment->payment_method }}
                                </td>

                                <td>
                                    Rp {{ number_format($payment->amount, 0, ',', '.') }}
                                </td>

                                <td>
                                    @if ($payment->status === 'pending')
                                        <span class="badge bg-warning text-dark">
                                            Menunggu
                                        </span>
                                    @elseif ($payment->status === 'approved')
                                        <span class="badge bg-success">
                                            Disetujui
                                        </span>
                                    @elseif ($payment->status === 'rejected')
                                        <span class="badge bg-danger">
                                            Ditolak
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            {{ ucfirst($payment->status) }}
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <a href="{{ route('admin.payments.show', $payment->id) }}"
                                       class="btn btn-sm btn-info text-white">
                                        <i class="bi bi-eye me-1"></i>
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7"
                                    class="text-center text-muted py-4">
                                    Belum ada pembayaran dari pelanggan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $payments->links() }}
            </div>

        </div>
    </div>
</div>
@endsection
