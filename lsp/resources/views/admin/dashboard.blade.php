@extends('layouts.app')

@section('content')
<div class="container py-4">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <div class="text-success small fw-bold text-uppercase">
                LSP FUTSAL MANAGEMENT
            </div>
            <h2 class="fw-bold mb-1">Dashboard Admin</h2>
            <p class="text-muted mb-0">
                Selamat datang, {{ auth()->user()->name }}. Pantau aktivitas website dari sini.
            </p>
        </div>

        <div class="text-muted small">
            <i class="bi bi-calendar3 me-1"></i>
            {{ now()->translatedFormat('l, d F Y') }}
        </div>
    </div>

    {{-- STATISTIK --}}
    <div class="row g-3 mb-4">

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="admin-stat-card">
                <div class="admin-stat-icon bg-primary-subtle text-primary">
                    <i class="bi bi-people"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Customer</div>
                    <h3 id="totalCustomers">{{ $stats['totalCustomers'] }}</h3>
                    <small class="text-muted">Pengguna terdaftar</small>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="admin-stat-card">
                <div class="admin-stat-icon bg-warning-subtle text-warning">
                    <i class="bi bi-person-check"></i>
                </div>
                <div>
                    <div class="text-muted small">Pendaftaran Menunggu</div>
                    <h3 id="pendingRegistrations">{{ $stats['pendingRegistrations'] }}</h3>
                    <small class="text-muted">Perlu verifikasi</small>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="admin-stat-card">
                <div class="admin-stat-icon bg-success-subtle text-success">
                    <i class="bi bi-dribbble"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Lapangan</div>
                    <h3 id="totalFields">{{ $stats['totalFields'] }}</h3>
                    <small class="text-muted">
    <span id="activeFields">{{ $stats['activeFields'] }}</span>
    lapangan aktif
</small>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="admin-stat-card">
                <div class="admin-stat-icon bg-info-subtle text-info">
                    <i class="bi bi-calendar-check"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Booking</div>
                    <h3 id="totalBookings">{{ $stats['totalBookings'] }}</h3>
                    <small class="text-muted">Seluruh pemesanan</small>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-6">
            <div class="admin-stat-card">
                <div class="admin-stat-icon bg-warning-subtle text-warning">
                    <i class="bi bi-clock-history"></i>
                </div>
                <div>
                    <div class="text-muted small">Booking Menunggu Persetujuan</div>
                    <h3 id="pendingBookings">{{ $stats['pendingBookings'] }}</h3>
                    <a href="{{ route('admin.bookings.index') }}"
                       class="small text-success text-decoration-none fw-semibold">
                        Periksa booking <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-6">
            <div class="admin-stat-card">
                <div class="admin-stat-icon bg-danger-subtle text-danger">
                    <i class="bi bi-wallet2"></i>
                </div>
                <div>
                    <div class="text-muted small">Pembayaran Menunggu Verifikasi</div>
                    <h3 id="pendingPayments">{{ $stats['pendingPayments'] }}</h3>
                    <a href="{{ route('admin.payments.index') }}"
                       class="small text-success text-decoration-none fw-semibold">
                        Periksa pembayaran <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

    </div>

    {{-- MENU CEPAT --}}
    <div class="admin-section mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <div class="small text-success fw-bold text-uppercase">
                    Kelola Website
                </div>
                <h5 class="fw-bold mb-0">Menu Pengelolaan</h5>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-6 col-md-3">
                <a href="{{ route('admin.fields.index') }}" class="admin-menu-card">
                    <i class="bi bi-dribbble"></i>
                    <span>Data Lapangan</span>
                </a>
            </div>

            <div class="col-6 col-md-3">
                <a href="{{ route('admin.bookings.index') }}" class="admin-menu-card">
                    <i class="bi bi-calendar-check"></i>
                    <span>Data Booking</span>
                </a>
            </div>

            <div class="col-6 col-md-3">
                <a href="{{ route('admin.payments.index') }}" class="admin-menu-card">
                    <i class="bi bi-wallet2"></i>
                    <span>Data Pembayaran</span>
                </a>
            </div>

            <div class="col-6 col-md-3">
                <a href="{{ route('admin.announcements.index') }}" class="admin-menu-card">
                    <i class="bi bi-megaphone"></i>
                    <span>Pengumuman</span>
                </a>
            </div>
        </div>
    </div>

    {{-- BOOKING TERBARU --}}
    <div class="admin-section mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <div class="small text-success fw-bold text-uppercase">
                    Aktivitas Customer
                </div>
                <h5 class="fw-bold mb-0">Booking Terbaru</h5>
            </div>

            <a href="{{ route('admin.bookings.index') }}"
               class="btn btn-outline-success btn-sm">
                Lihat Semua <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="table-responsive">
            <table class="table align-middle admin-table">
                <thead>
                    <tr>
                        <th>Customer</th>
                        <th>Lapangan</th>
                        <th>Tanggal</th>
                        <th>Waktu</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="recentBookingsBody">
                    @forelse($recentBookings as $booking)
                        <tr>
                            <td class="fw-semibold">
                                {{ $booking->user?->name ?? '-' }}
                            </td>
                            <td>{{ $booking->field?->field_name ?? '-' }}</td>
                            <td>{{ \Carbon\Carbon::parse($booking->booking_date)->format('d-m-Y') }}</td>
                            <td>
                                {{ \Carbon\Carbon::parse($booking->start_time)->format('H:i') }}
                                -
                                {{ \Carbon\Carbon::parse($booking->end_time)->format('H:i') }}
                            </td>
                            <td>
                                Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                            </td>
                            <td>
                                @if($booking->status === 'approved')
                                    <span class="badge bg-success">Disetujui</span>
                                @elseif($booking->status === 'pending')
                                    <span class="badge bg-warning text-dark">Menunggu</span>
                                @elseif($booking->status === 'rejected')
                                    <span class="badge bg-danger">Ditolak</span>
                                @else
                                    <span class="badge bg-secondary">
                                        {{ ucfirst($booking->status) }}
                                    </span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.bookings.show', $booking->id) }}"
                                   class="btn btn-sm btn-outline-success">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                Belum ada data booking.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- PEMBAYARAN TERBARU --}}
    <div class="admin-section">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <div class="small text-success fw-bold text-uppercase">
                    Transaksi
                </div>
                <h5 class="fw-bold mb-0">Pembayaran Terbaru</h5>
            </div>

            <a href="{{ route('admin.payments.index') }}"
               class="btn btn-outline-success btn-sm">
                Lihat Semua <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="table-responsive">
            <table class="table align-middle admin-table">
                <thead>
                    <tr>
                        <th>Customer</th>
                        <th>Lapangan</th>
                        <th>Metode</th>
                        <th>Jumlah</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="recentPaymentsBody">
                    @forelse($recentPayments as $payment)
                        <tr>
                            <td class="fw-semibold">
                                {{ $payment->booking?->user?->name ?? '-' }}
                            </td>
                            <td>
                                {{ $payment->booking?->field?->field_name ?? '-' }}
                            </td>
                            <td>{{ $payment->payment_method }}</td>
                            <td>
                                Rp {{ number_format($payment->amount, 0, ',', '.') }}
                            </td>
                            <td>
                                @if($payment->status === 'approved')
                                    <span class="badge bg-success">Diterima</span>
                                @elseif($payment->status === 'pending')
                                    <span class="badge bg-warning text-dark">Menunggu</span>
                                @else
                                    <span class="badge bg-danger">Ditolak</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.payments.show', $payment->id) }}"
                                   class="btn btn-sm btn-outline-success">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Belum ada data pembayaran.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection

@push('styles')
<style>
    .admin-stat-card {
        height: 100%;
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 20px;
        background: #fff;
        border: 1px solid #e5ece7;
        border-radius: 14px;
        box-shadow: 0 3px 12px rgba(20, 60, 35, .04);
    }

    .admin-stat-icon {
        width: 52px;
        height: 52px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        font-size: 23px;
    }

    .admin-stat-card h3 {
        font-size: 25px;
        font-weight: 800;
        margin: 3px 0;
        color: #17251c;
    }

    .admin-section {
        background: #fff;
        padding: 22px;
        border: 1px solid #e5ece7;
        border-radius: 15px;
        box-shadow: 0 3px 12px rgba(20, 60, 35, .04);
    }

    .admin-menu-card {
        min-height: 105px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 10px;
        color: #173b27;
        text-decoration: none;
        background: #f5f9f6;
        border: 1px solid #e1ebe4;
        border-radius: 12px;
        font-weight: 600;
        transition: .2s ease;
    }

    .admin-menu-card i {
        font-size: 27px;
        color: #15945a;
    }

    .admin-menu-card:hover {
        background: #e8f5ec;
        border-color: #15945a;
        transform: translateY(-3px);
    }

    .admin-table thead th {
        background: #f5f8f6;
        color: #526158;
        font-size: 12px;
        white-space: nowrap;
        border-bottom: 1px solid #e3eae5;
    }

    .admin-table tbody td {
        font-size: 13px;
        white-space: nowrap;
    }

    @media (max-width: 576px) {
        .admin-section {
            padding: 15px;
        }

        .admin-stat-card {
            padding: 15px;
        }
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const endpoint = @json(route('admin.dashboard.data'));
    const statusElement = document.getElementById('realtimeStatus');

    let isFetching = false;

    function formatRupiah(value) {
        return 'Rp ' + new Intl.NumberFormat('id-ID', {
            maximumFractionDigits: 0
        }).format(value);
    }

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

    function bookingStatus(status) {
        const statuses = {
            approved: ['Disetujui', 'success'],
            pending: ['Menunggu', 'warning'],
            rejected: ['Ditolak', 'danger'],
            cancelled: ['Dibatalkan', 'secondary']
        };

        const result = statuses[status] || [status, 'secondary'];

        return `<span class="badge bg-${result[1]} ${result[1] === 'warning' ? 'text-dark' : ''}">
            ${escapeHtml(result[0])}
        </span>`;
    }

    function paymentStatus(status) {
        const statuses = {
            approved: ['Diterima', 'success'],
            pending: ['Menunggu', 'warning'],
            rejected: ['Ditolak', 'danger']
        };

        const result = statuses[status] || [status, 'secondary'];

        return `<span class="badge bg-${result[1]} ${result[1] === 'warning' ? 'text-dark' : ''}">
            ${escapeHtml(result[0])}
        </span>`;
    }

    function updateStatistics(stats) {
        const elements = {
            totalCustomers: stats.totalCustomers,
            pendingRegistrations: stats.pendingRegistrations,
            totalFields: stats.totalFields,
            activeFields: stats.activeFields,
            totalBookings: stats.totalBookings,
            pendingBookings: stats.pendingBookings,
            pendingPayments: stats.pendingPayments
        };

        Object.entries(elements).forEach(([id, value]) => {
            const element = document.getElementById(id);

            if (element) {
                element.textContent = value;
            }
        });
    }

    function updateBookings(bookings) {
        const tbody = document.getElementById('recentBookingsBody');

        if (!tbody) return;

        if (!bookings.length) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">
                        Belum ada data booking.
                    </td>
                </tr>
            `;
            return;
        }

        tbody.innerHTML = bookings.map(booking => `
            <tr>
                <td class="fw-semibold">${escapeHtml(booking.customer)}</td>
                <td>${escapeHtml(booking.field)}</td>
                <td>${escapeHtml(booking.date)}</td>
                <td>
                    ${escapeHtml(booking.start_time)}
                    -
                    ${escapeHtml(booking.end_time)}
                </td>
                <td>${formatRupiah(booking.total_price)}</td>
                <td>${bookingStatus(booking.status)}</td>
                <td>
                    <a href="/admin/bookings/${encodeURIComponent(booking.id)}"
                       class="btn btn-sm btn-outline-success">
                        Detail
                    </a>
                </td>
            </tr>
        `).join('');
    }

    function updatePayments(payments) {
        const tbody = document.getElementById('recentPaymentsBody');

        if (!tbody) return;

        if (!payments.length) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">
                        Belum ada data pembayaran.
                    </td>
                </tr>
            `;
            return;
        }

        tbody.innerHTML = payments.map(payment => `
            <tr>
                <td class="fw-semibold">${escapeHtml(payment.customer)}</td>
                <td>${escapeHtml(payment.field)}</td>
                <td>${escapeHtml(payment.method)}</td>
                <td>${formatRupiah(payment.amount)}</td>
                <td>${paymentStatus(payment.status)}</td>
                <td>
                    <a href="/admin/payments/${encodeURIComponent(payment.id)}"
                       class="btn btn-sm btn-outline-success">
                        Detail
                    </a>
                </td>
            </tr>
        `).join('');
    }

    async function refreshDashboard() {
        if (isFetching || document.hidden) return;

        isFetching = true;

        try {
            const response = await fetch(endpoint, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin',
                cache: 'no-store'
            });

            if (!response.ok) {
                throw new Error('Server memberikan respons ' + response.status);
            }

            const data = await response.json();

            updateStatistics(data.stats);
            updateBookings(data.recentBookings);
            updatePayments(data.recentPayments);

            statusElement.innerHTML = `
                <span class="text-success">
                    <i class="bi bi-circle-fill" style="font-size:7px"></i>
                    Live · Diperbarui pukul ${escapeHtml(data.updatedAt)}
                </span>
            `;

        } catch (error) {
            console.error('Dashboard realtime:', error);

            statusElement.innerHTML = `
                <span class="text-danger">
                    <i class="bi bi-exclamation-circle"></i>
                    Gagal memperbarui data. Mencoba kembali...
                </span>
            `;
        } finally {
            isFetching = false;
        }
    }

    // Ambil data ketika dashboard pertama kali dibuka.
    refreshDashboard();

    // Perbarui setiap 5 detik.
    setInterval(refreshDashboard, 5000);

    // Segera perbarui ketika pengguna kembali ke tab dashboard.
    document.addEventListener('visibilitychange', function () {
        if (!document.hidden) {
            refreshDashboard();
        }
    });

});
</script>
@endpush