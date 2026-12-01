
@extends('layouts.app')

@section('content')
<div class="container py-4">

    {{-- HERO BANNER --}}
    <section class="lsp-hero mb-4">
        <div class="lsp-hero-content">
            <span class="lsp-eyebrow">
                <i class="bi bi-lightning-charge-fill"></i>
                PLAY • COMPETE • WIN
            </span>

            <h1 class="display-5 fw-bold mt-3">
                Saatnya Tunjukkan<br>
                Permainan Terbaikmu!
            </h1>

            <p class="mt-3 mb-4">
                Pesan lapangan futsal favoritmu dengan mudah.
                Nikmati pengalaman bermain yang nyaman bersama LSP FUTSAL.
            </p>

            <a href="{{ route('customer.bookings.create') }}"
               class="btn btn-success btn-lg fw-semibold">
                <i class="bi bi-calendar-check me-2"></i>
                Booking Sekarang
            </a>
        </div>

        <div class="lsp-hero-decoration">
            <i class="bi bi-dribbble"></i>
        </div>
    </section>

    {{-- STATISTIK --}}
    <div class="row g-3 mb-4">
        <div class="col-12 col-md-4">
            <div class="lsp-stat-card">
                <div class="lsp-stat-icon bg-primary-subtle text-primary">
                    <i class="bi bi-calendar2-week"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Booking</div>
                    <div class="fs-3 fw-bold">{{ $totalBookings }}</div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="lsp-stat-card">
                <div class="lsp-stat-icon bg-warning-subtle text-warning-emphasis">
                    <i class="bi bi-clock-history"></i>
                </div>
                <div>
                    <div class="text-muted small">Menunggu Persetujuan</div>
                    <div class="fs-3 fw-bold">{{ $pendingBookings }}</div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="lsp-stat-card">
                <div class="lsp-stat-icon bg-success-subtle text-success">
                    <i class="bi bi-check-circle"></i>
                </div>
                <div>
                    <div class="text-muted small">Booking Disetujui</div>
                    <div class="fs-3 fw-bold">{{ $approvedBookings }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- LAPANGAN --}}
    <section class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <span class="lsp-section-label">PILIH TEMPAT BERMAIN</span>
                <h3 class="fw-bold mb-0">Lapangan Kami</h3>
            </div>

            <a href="{{ route('customer.bookings.create') }}"
               class="btn btn-outline-success">
                Booking <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="row g-3">
            @forelse ($fields as $field)
                <div class="col-12 col-md-4">
                    <div class="card lsp-field-card h-100">
                        @if ($field->image)
                            <img
                                src="{{ asset('storage/' . $field->image) }}"
                                class="card-img-top"
                                alt="{{ $field->field_name }}"
                            >
                        @else
                            <div class="lsp-image-placeholder">
                                <i class="bi bi-image"></i>
                                <span>Foto lapangan belum tersedia</span>
                            </div>
                        @endif

                        <div class="card-body">
                            <h5 class="fw-bold">{{ $field->field_name }}</h5>

                            <p class="text-muted small">
                                {{ $field->description ?: 'Lapangan futsal LSP FUTSAL.' }}
                            </p>

                            <div class="d-flex justify-content-between align-items-center">
                                <strong class="text-success">
                                    Rp {{ number_format($field->price_per_hour, 0, ',', '.') }}
                                    <small class="text-muted fw-normal">/jam</small>
                                </strong>

                                <span class="badge bg-success-subtle text-success">
                                    Tersedia
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-light border">
                        Belum ada lapangan aktif yang tersedia.
                    </div>
                </div>
            @endforelse
        </div>
    </section>

    {{-- VIDEO PROMOSI --}}
    <section class="mb-5">
        <div class="mb-3">
            <span class="lsp-section-label">RASAKAN PENGALAMANNYA</span>
            <h3 class="fw-bold mb-0">Galeri Video LSP FUTSAL</h3>
        </div>

        <div class="lsp-video-card">
            @if (file_exists(public_path('videos/promosi-futsal.mp4')))
                <video controls preload="metadata"
                       poster="{{ asset('images/video-poster.jpg') }}">
                    <source src="{{ asset('videos/promosi-futsal.mp4') }}"
                            type="video/mp4">
                    Browser Anda tidak mendukung pemutar video.
                </video>
            @else
                <div class="lsp-video-placeholder">
                    <div class="lsp-play-icon">
                        <i class="bi bi-play-fill"></i>
                    </div>
                    <h5 class="fw-bold mt-3">Video Promosi LSP FUTSAL</h5>
                    <p class="mb-0">
                        Video akan ditampilkan setelah file promosi ditambahkan.
                    </p>
                </div>
            @endif
        </div>
    </section>

    {{-- BOOKING TERBARU --}}
    <section class="mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <span class="lsp-section-label">AKTIVITAS KAMU</span>
                <h3 class="fw-bold mb-0">Booking Terbaru</h3>
            </div>

            <a href="{{ route('customer.bookings.index') }}"
               class="btn btn-outline-success">
                Lihat Semua
            </a>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Lapangan</th>
                            <th>Tanggal</th>
                            <th>Waktu</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($bookings as $booking)
                            <tr>
                                <td class="fw-semibold">
                                    {{ $booking->field->field_name ?? '-' }}
                                </td>
                                <td>
                                    {{ \Carbon\Carbon::parse($booking->booking_date)->format('d-m-Y') }}
                                </td>
                                <td>
                                    {{ substr($booking->start_time, 0, 5) }}
                                    - {{ substr($booking->end_time, 0, 5) }}
                                </td>
                                <td>
                                    @if ($booking->status === 'pending')
                                        <span class="badge bg-warning text-dark">Menunggu</span>
                                    @elseif ($booking->status === 'approved')
                                        <span class="badge bg-success">Disetujui</span>
                                    @elseif ($booking->status === 'rejected')
                                        <span class="badge bg-danger">Ditolak</span>
                                    @else
                                        <span class="badge bg-secondary">
                                            {{ ucfirst($booking->status) }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    Kamu belum memiliki booking.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>

</div>
@endsection
