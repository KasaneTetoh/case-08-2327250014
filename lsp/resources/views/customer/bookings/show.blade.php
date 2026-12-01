@extends('layouts.app')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Detail Booking</h3>
            <p class="text-muted mb-0">
                Informasi pemesanan lapangan Anda.
            </p>
        </div>


{{-- Bagian pembayaran pelanggan --}}
@if ($booking->status === 'approved' && !$booking->payment)

    <div class="alert alert-warning mt-4">
        <strong>Booking sudah disetujui!</strong>
        <p class="mb-2">
            Silakan lanjutkan pembayaran dan unggah bukti pembayaran Anda.
        </p>

        <a
            href="{{ route('customer.payments.create', $booking->id) }}"
            class="btn btn-primary"
        >
            <i class="bi bi-credit-card me-1"></i>
            Bayar Sekarang
        </a>
    </div>

@elseif ($booking->payment)

    <div class="card border mt-4">
        <div class="card-body">

            <h5 class="fw-bold">Informasi Pembayaran</h5>

            <p class="mb-1">
                Metode:
                <strong>{{ $booking->payment->payment_method }}</strong>
            </p>

            <p class="mb-1">
                Nominal:
                <strong>
                    Rp {{ number_format($booking->payment->amount, 0, ',', '.') }}
                </strong>
            </p>

            <p class="mb-2">
                Status Pembayaran:

                @if ($booking->payment->status === 'pending')
                    <span class="badge bg-warning text-dark">
                        Menunggu Verifikasi
                    </span>
                @elseif ($booking->payment->status === 'approved')
                    <span class="badge bg-success">
                        Pembayaran Disetujui
                    </span>
                @elseif ($booking->payment->status === 'rejected')
                    <span class="badge bg-danger">
                        Pembayaran Ditolak
                    </span>
                @else
                    <span class="badge bg-secondary">
                        {{ ucfirst($booking->payment->status) }}
                    </span>
                @endif
            </p>

            @if ($booking->payment->proof_image)
                <div class="mt-3">
                    <p class="fw-semibold mb-2">Bukti Pembayaran:</p>

                    <img
                        src="{{ asset('storage/' . $booking->payment->proof_image) }}"
                        alt="Bukti Pembayaran"
                        class="img-fluid rounded border"
                        style="max-height: 250px;"
                    >
                </div>
            @endif

        </div>
    </div>

@endif

        <a href="{{ route('customer.bookings.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-start mb-4">
                <div>
                    <h4 class="fw-bold mb-1">
                        {{ $booking->field->field_name ?? 'Lapangan tidak tersedia' }}
                    </h4>

                    <span class="text-muted">
                        Booking #{{ $booking->id }}
                    </span>
                </div>

                @if ($booking->status === 'pending')
                    <span class="badge bg-warning text-dark fs-6">
                        Menunggu Verifikasi
                    </span>
                @elseif ($booking->status === 'approved')
                    <span class="badge bg-success fs-6">
                        Disetujui
                    </span>
                @elseif ($booking->status === 'rejected')
                    <span class="badge bg-danger fs-6">
                        Ditolak
                    </span>
                @elseif ($booking->status === 'cancelled')
                    <span class="badge bg-secondary fs-6">
                        Dibatalkan
                    </span>
                @else
                    <span class="badge bg-dark fs-6">
                        {{ ucfirst($booking->status) }}
                    </span>
                @endif
            </div>

            @if ($booking->field && $booking->field->image)
                <div class="mb-4">
                    <img
                        src="{{ asset('storage/' . $booking->field->image) }}"
                        alt="{{ $booking->field->field_name }}"
                        class="img-fluid rounded"
                        style="max-height: 280px; width: 100%; object-fit: cover;"
                    >
                </div>
            @endif

            <h5 class="fw-bold mb-3">Informasi Pemesanan</h5>

            <div class="table-responsive">
                <table class="table table-bordered">
                    <tr>
                        <th width="35%">Tanggal Booking</th>
                        <td>
                            {{ \Carbon\Carbon::parse($booking->booking_date)->format('d-m-Y') }}
                        </td>
                    </tr>

                    <tr>
                        <th>Jam Mulai</th>
                        <td>{{ substr($booking->start_time, 0, 5) }}</td>
                    </tr>

                    <tr>
                        <th>Jam Selesai</th>
                        <td>{{ substr($booking->end_time, 0, 5) }}</td>
                    </tr>

                    <tr>
                        <th>Total Harga</th>
                        <td class="fw-bold text-primary">
                            Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                        </td>
                    </tr>

                    <tr>
                        <th>Status Booking</th>
                        <td>{{ ucfirst($booking->status) }}</td>
                    </tr>

                    <tr>
                        <th>Dibuat Pada</th>
                        <td>
                            {{ $booking->created_at->format('d-m-Y H:i') }}
                        </td>
                    </tr>
                </table>
            </div>

            <div class="alert alert-info mt-3">
                @if ($booking->status === 'pending')
                    Booking Anda sedang menunggu verifikasi admin.
                @elseif ($booking->status === 'approved')
                    Booking Anda telah disetujui. Silakan lanjutkan ke proses pembayaran.
                @elseif ($booking->status === 'rejected')
                    Booking Anda ditolak oleh admin. Silakan hubungi administrator jika memerlukan informasi lebih lanjut.
                @elseif ($booking->status === 'cancelled')
                    Booking ini telah dibatalkan.
                @endif
            </div>

            <a href="{{ route('customer.bookings.index') }}"
               class="btn btn-primary">
                Lihat Riwayat Booking
            </a>

        </div>
    </div>

</div>
@endsection
