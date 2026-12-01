@extends('layouts.app')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Detail Booking</h3>
            <p class="text-muted mb-0">
                Periksa informasi pemesanan pelanggan.
            </p>
        </div>

        <a href="{{ route('admin.bookings.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-start mb-4">
                <div>
                    <h4 class="fw-bold">
                        Booking #{{ $booking->id }}
                    </h4>

                    <p class="text-muted mb-0">
                        Dibuat pada
                        {{ $booking->created_at->format('d-m-Y H:i') }}
                    </p>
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

            <hr>

            <h5 class="fw-bold mb-3">Informasi Pelanggan</h5>

            <div class="table-responsive">
                <table class="table table-bordered">
                    <tr>
                        <th width="30%">Nama Pelanggan</th>
                        <td>{{ $booking->user->name ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Email</th>
                        <td>{{ $booking->user->email ?? '-' }}</td>
                    </tr>
                </table>
            </div>

            <h5 class="fw-bold mt-4 mb-3">Informasi Lapangan</h5>

            @if ($booking->field && $booking->field->image)
                <div class="mb-3">
                    <img
                        src="{{ asset('storage/' . $booking->field->image) }}"
                        alt="{{ $booking->field->field_name }}"
                        class="img-fluid rounded"
                        style="max-height: 250px; width: 100%; object-fit: cover;"
                    >
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered">
                    <tr>
                        <th width="30%">Nama Lapangan</th>
                        <td>{{ $booking->field->field_name ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Tanggal Booking</th>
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
                </table>
            </div>

            @if ($booking->payment)
                <h5 class="fw-bold mt-4 mb-3">Informasi Pembayaran</h5>

                <div class="alert alert-info">
                    Booking ini sudah memiliki data pembayaran.
                    Status pembayaran:
                    <strong>{{ ucfirst($booking->payment->status) }}</strong>
                </div>
            @endif

            @if ($booking->status === 'pending')
                <hr>

                <h5 class="fw-bold mb-3">Verifikasi Booking</h5>

                <p class="text-muted">
                    Periksa jadwal dan informasi pelanggan sebelum mengambil keputusan.
                </p>

                <div class="d-flex flex-wrap gap-2">

                    <form
                        action="{{ route('admin.bookings.updateStatus', $booking->id) }}"
                        method="POST"
                        onsubmit="return confirm('Yakin ingin menyetujui booking ini?')"
                    >
                        @csrf
                        @method('PATCH')

                        <input type="hidden" name="status" value="approved">

                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-check-circle me-1"></i>
                            Setujui Booking
                        </button>
                    </form>

                    <form
                        action="{{ route('admin.bookings.updateStatus', $booking->id) }}"
                        method="POST"
                        onsubmit="return confirm('Yakin ingin menolak booking ini?')"
                    >
                        @csrf
                        @method('PATCH')

                        <input type="hidden" name="status" value="rejected">

                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-x-circle me-1"></i>
                            Tolak Booking
                        </button>
                    </form>

                </div>

            @elseif ($booking->status === 'approved')
                <div class="alert alert-success mt-4">
                    <i class="bi bi-check-circle me-1"></i>
                    Booking ini sudah disetujui. Pelanggan dapat melanjutkan proses pembayaran.
                </div>

            @elseif ($booking->status === 'rejected')
                <div class="alert alert-danger mt-4">
                    <i class="bi bi-x-circle me-1"></i>
                    Booking ini sudah ditolak.
                </div>

            @elseif ($booking->status === 'cancelled')
                <div class="alert alert-secondary mt-4">
                    Booking ini sudah dibatalkan.
                </div>
            @endif

        </div>
    </div>
</div>
@endsection
