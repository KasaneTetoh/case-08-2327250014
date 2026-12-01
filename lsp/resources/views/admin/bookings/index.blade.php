@extends('layouts.app')

@section('content')
<div class="container py-4">

    <div class="mb-4">
        <h3 class="fw-bold mb-1">Data Booking Pelanggan</h3>
        <p class="text-muted mb-0">
            Periksa dan kelola seluruh pemesanan lapangan.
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
                            <th>Tanggal</th>
                            <th>Waktu</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($bookings as $booking)
                            <tr>
                                <td>
                                    {{ $bookings->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    <strong>
                                        {{ $booking->user->name ?? 'Pengguna tidak tersedia' }}
                                    </strong>
                                    <div class="small text-muted">
                                        {{ $booking->user->email ?? '' }}
                                    </div>
                                </td>

                                <td>
                                    {{ $booking->field->field_name ?? 'Lapangan tidak tersedia' }}
                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse($booking->booking_date)->format('d-m-Y') }}
                                </td>

                                <td>
                                    {{ substr($booking->start_time, 0, 5) }}
                                    -
                                    {{ substr($booking->end_time, 0, 5) }}
                                </td>

                                <td>
                                    Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                                </td>

                                <td>
                                    @if ($booking->status === 'pending')
                                        <span class="badge bg-warning text-dark">
                                            Menunggu
                                        </span>
                                    @elseif ($booking->status === 'approved')
                                        <span class="badge bg-success">
                                            Disetujui
                                        </span>
                                    @elseif ($booking->status === 'rejected')
                                        <span class="badge bg-danger">
                                            Ditolak
                                        </span>
                                    @elseif ($booking->status === 'cancelled')
                                        <span class="badge bg-secondary">
                                            Dibatalkan
                                        </span>
                                    @else
                                        <span class="badge bg-dark">
                                            {{ ucfirst($booking->status) }}
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <a href="{{ route('admin.bookings.show', $booking->id) }}"
                                       class="btn btn-sm btn-info text-white">
                                        <i class="bi bi-eye me-1"></i>
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8"
                                    class="text-center text-muted py-4">
                                    Belum ada booking dari pelanggan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $bookings->links() }}
            </div>

        </div>
    </div>
</div>
@endsection
