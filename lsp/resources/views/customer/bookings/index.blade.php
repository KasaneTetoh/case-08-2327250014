@extends('layouts.app')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Riwayat Booking</h3>
            <p class="text-muted mb-0">
                Daftar pemesanan lapangan futsal Anda.
            </p>
        </div>

        <a href="{{ route('customer.bookings.create') }}"
           class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>
            Booking Lapangan
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Lapangan</th>
                            <th>Tanggal</th>
                            <th>Jam</th>
                            <th>Total Harga</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tbody id="customerBookingsBody">
    @forelse($bookings as $booking)
        {{-- Isi baris booking yang sudah ada, jangan dihapus --}}
    @empty
        <tr>
            <td colspan="7" class="text-center text-muted">
                Belum ada riwayat booking.
            </td>
        </tr>
    @endforelse
</tbody>
                        @forelse ($bookings as $booking)
                            <tr>
                                <td>
                                    {{ $bookings->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    <strong>
                                        {{ $booking->field->field_name ?? 'Lapangan tidak tersedia' }}
                                    </strong>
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
                                    <a href="{{ route('customer.bookings.show', $booking->id) }}"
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
                                    Anda belum memiliki booking.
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

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const endpoint = @json(route('customer.bookings.data'));

    const tbody = document.getElementById('customerBookingsBody');
    const statusElement = document.getElementById('customerRealtimeStatus');

    let isFetching = false;

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, function (char) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[char];
        });
    }

    function rupiah(value) {
        return 'Rp ' + new Intl.NumberFormat('id-ID', {
            maximumFractionDigits: 0
        }).format(value);
    }

    function statusBadge(status) {
        const statuses = {
            pending: ['Menunggu', 'warning'],
            approved: ['Disetujui', 'success'],
            rejected: ['Ditolak', 'danger'],
            cancelled: ['Dibatalkan', 'secondary']
        };

        const result = statuses[status] || [status, 'secondary'];

        return `
            <span class="badge bg-${result[1]} ${result[1] === 'warning' ? 'text-dark' : ''}">
                ${escapeHtml(result[0])}
            </span>
        `;
    }

    function renderBookings(bookings) {
        if (!bookings.length) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">
                        Belum ada riwayat booking.
                    </td>
                </tr>
            `;
            return;
        }

        tbody.innerHTML = bookings.map((booking, index) => `
            <tr>
                <td>${index + 1}</td>
                <td class="fw-semibold">${escapeHtml(booking.field)}</td>
                <td>${escapeHtml(booking.date)}</td>
                <td>
                    ${escapeHtml(booking.start_time)}
                    -
                    ${escapeHtml(booking.end_time)}
                </td>
                <td>${rupiah(booking.total_price)}</td>
                <td>${statusBadge(booking.status)}</td>
                <td>
                    <a href="/customer/bookings/${encodeURIComponent(booking.id)}"
                       class="btn btn-sm btn-info text-white">
                        <i class="bi bi-eye"></i> Detail
                    </a>
                </td>
            </tr>
        `).join('');
    }

    async function refreshBookings() {
        if (isFetching || document.hidden) return;

        isFetching = true;

        try {
            const response = await fetch(endpoint, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin',
                cache: 'no-store'
            });

            if (!response.ok) {
                throw new Error('HTTP ' + response.status);
            }

            const data = await response.json();

            renderBookings(data.bookings);

            statusElement.innerHTML = `
                <span class="text-success">
                    <i class="bi bi-circle-fill" style="font-size:7px"></i>
                    Status diperbarui otomatis · ${escapeHtml(data.updatedAt)}
                </span>
            `;

        } catch (error) {
            console.error('Realtime booking:', error);

            statusElement.innerHTML = `
                <span class="text-danger">
                    Gagal memperbarui status. Mencoba kembali...
                </span>
            `;
        } finally {
            isFetching = false;
        }
    }

    // Pembaruan pertama
    refreshBookings();

    // Pemeriksaan setiap 5 detik
    setInterval(refreshBookings, 5000);

    // Perbarui ketika pengguna kembali membuka tab
    document.addEventListener('visibilitychange', function () {
        if (!document.hidden) {
            refreshBookings();
        }
    });

});
</script>
@endpush
