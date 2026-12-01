@extends('layouts.app')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Detail Pembayaran</h3>
            <p class="text-muted mb-0">
                Periksa bukti pembayaran pelanggan.
            </p>
        </div>

        <a href="{{ route('admin.payments.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="fw-bold mb-1">
                        Pembayaran #{{ $payment->id }}
                    </h4>

                    <span class="text-muted">
                        Booking #{{ $payment->booking->id }}
                    </span>
                </div>

                @if ($payment->status === 'pending')
                    <span class="badge bg-warning text-dark fs-6">
                        Menunggu Verifikasi
                    </span>
                @elseif ($payment->status === 'approved')
                    <span class="badge bg-success fs-6">
                        Disetujui
                    </span>
                @elseif ($payment->status === 'rejected')
                    <span class="badge bg-danger fs-6">
                        Ditolak
                    </span>
                @else
                    <span class="badge bg-secondary fs-6">
                        {{ ucfirst($payment->status) }}
                    </span>
                @endif
            </div>

            <hr>

            <h5 class="fw-bold mb-3">Informasi Pelanggan</h5>

            <div class="table-responsive">
                <table class="table table-bordered">
                    <tr>
                        <th width="30%">Nama Pelanggan</th>
                        <td>{{ $payment->booking->user->name ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Email</th>
                        <td>{{ $payment->booking->user->email ?? '-' }}</td>
                    </tr>
                </table>
            </div>

            <h5 class="fw-bold mt-4 mb-3">Informasi Booking</h5>

            <div class="table-responsive">
                <table class="table table-bordered">
                    <tr>
                        <th width="30%">Lapangan</th>
                        <td>
                            {{ $payment->booking->field->field_name ?? '-' }}
                        </td>
                    </tr>

                    <tr>
                        <th>Tanggal Booking</th>
                        <td>
                            {{ \Carbon\Carbon::parse($payment->booking->booking_date)->format('d-m-Y') }}
                        </td>
                    </tr>

                    <tr>
                        <th>Jam</th>
                        <td>
                            {{ substr($payment->booking->start_time, 0, 5) }}
                            -
                            {{ substr($payment->booking->end_time, 0, 5) }}
                        </td>
                    </tr>
                </table>
            </div>

            <h5 class="fw-bold mt-4 mb-3">Informasi Pembayaran</h5>

            <div class="table-responsive">
                <table class="table table-bordered">
                    <tr>
                        <th width="30%">Metode Pembayaran</th>
                        <td>{{ $payment->payment_method }}</td>
                    </tr>

                    <tr>
                        <th>Nominal</th>
                        <td class="fw-bold text-primary">
                            Rp {{ number_format($payment->amount, 0, ',', '.') }}
                        </td>
                    </tr>

                    <tr>
                        <th>Status</th>
                        <td>{{ ucfirst($payment->status) }}</td>
                    </tr>

                    <tr>
                        <th>Dikirim Pada</th>
                        <td>
                            {{ $payment->created_at->format('d-m-Y H:i') }}
                        </td>
                    </tr>
                </table>
            </div>

            <h5 class="fw-bold mt-4 mb-3">Bukti Pembayaran</h5>

            @if ($payment->proof_image)
                <div class="mb-4">
                    <a href="{{ asset('storage/' . $payment->proof_image) }}"
                       target="_blank">
                        <img
                            src="{{ asset('storage/' . $payment->proof_image) }}"
                            alt="Bukti Pembayaran Pelanggan"
                            class="img-fluid rounded border"
                            style="max-height: 450px; width: 100%; object-fit: contain;"
                        >
                    </a>

                    <small class="text-muted d-block mt-2">
                        Klik gambar untuk melihat ukuran aslinya.
                    </small>
                </div>
            @else
                <div class="alert alert-warning">
                    Bukti pembayaran belum tersedia.
                </div>
            @endif

            @if ($payment->status === 'pending')
                <hr>

                <h5 class="fw-bold mb-3">Verifikasi Pembayaran</h5>

                <p class="text-muted">
                    Periksa nominal dan bukti pembayaran sebelum mengambil keputusan.
                </p>

                <div class="d-flex flex-wrap gap-2">

                    <form
                        action="{{ route('admin.payments.updateStatus', $payment->id) }}"
                        method="POST"
                        onsubmit="return confirm('Yakin ingin menyetujui pembayaran ini?')"
                    >
                        @csrf
                        @method('PATCH')

                        <input type="hidden" name="status" value="approved">

                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-check-circle me-1"></i>
                            Setujui Pembayaran
                        </button>
                    </form>

                    <form
                        action="{{ route('admin.payments.updateStatus', $payment->id) }}"
                        method="POST"
                        onsubmit="return confirm('Yakin ingin menolak pembayaran ini?')"
                    >
                        @csrf
                        @method('PATCH')

                        <input type="hidden" name="status" value="rejected">

                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-x-circle me-1"></i>
                            Tolak Pembayaran
                        </button>
                    </form>

                </div>

            @elseif ($payment->status === 'approved')
                <div class="alert alert-success mt-4">
                    <i class="bi bi-check-circle me-1"></i>
                    Pembayaran telah disetujui oleh admin.
                </div>

            @elseif ($payment->status === 'rejected')
                <div class="alert alert-danger mt-4">
                    <i class="bi bi-x-circle me-1"></i>
                    Pembayaran telah ditolak oleh admin.
                </div>
            @endif

        </div>
    </div>
</div>
@endsection
