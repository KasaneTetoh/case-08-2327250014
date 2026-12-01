@extends('layouts.app')

@section('content')
<div class="container py-4">

    <div class="mb-4">
        <h3 class="fw-bold">Konfirmasi Pembayaran</h3>
        <p class="text-muted">
            Lengkapi pembayaran booking lapangan Anda.
        </p>
    </div>

    <div class="row g-4">

        {{-- Ringkasan Booking --}}
        <div class="col-md-5">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0">Ringkasan Booking</h5>
                </div>

                <div class="card-body">

                    @if ($booking->field && $booking->field->image)
                        <img
                            src="{{ asset('storage/' . $booking->field->image) }}"
                            alt="{{ $booking->field->field_name }}"
                            class="img-fluid rounded mb-3"
                            style="width: 100%; height: 180px; object-fit: cover;"
                        >
                    @endif

                    <h5 class="fw-bold">
                        {{ $booking->field->field_name ?? 'Lapangan tidak tersedia' }}
                    </h5>

                    <hr>

                    <div class="mb-3">
                        <small class="text-muted">Nomor Booking</small>
                        <div class="fw-semibold">
                            #{{ $booking->id }}
                        </div>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted">Tanggal</small>
                        <div class="fw-semibold">
                            {{ \Carbon\Carbon::parse($booking->booking_date)->format('d-m-Y') }}
                        </div>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted">Waktu</small>
                        <div class="fw-semibold">
                            {{ substr($booking->start_time, 0, 5) }}
                            -
                            {{ substr($booking->end_time, 0, 5) }}
                        </div>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted">Status Booking</small>
                        <div>
                            <span class="badge bg-success">
                                Disetujui
                            </span>
                        </div>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-bold">Total Pembayaran</span>
                        <h5 class="fw-bold text-primary mb-0">
                            Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                        </h5>
                    </div>

                </div>
            </div>
        </div>

        {{-- Form Pembayaran --}}
        <div class="col-md-7">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Form Pembayaran</h5>
                </div>

                <div class="card-body p-4">

                    <form
                        action="{{ route('customer.payments.store', $booking->id) }}"
                        method="POST"
                        enctype="multipart/form-data"
                    >
                        @csrf

                        <div class="mb-3">
                            <label for="payment_method" class="form-label">
                                Metode Pembayaran
                                <span class="text-danger">*</span>
                            </label>

                            <select
                                name="payment_method"
                                id="payment_method"
                                class="form-select @error('payment_method') is-invalid @enderror"
                                required
                            >
                                <option value="">-- Pilih Metode Pembayaran --</option>

                                <option value="Transfer Bank"
                                    {{ old('payment_method') == 'Transfer Bank' ? 'selected' : '' }}>
                                    Transfer Bank
                                </option>

                                <option value="E-Wallet"
                                    {{ old('payment_method') == 'E-Wallet' ? 'selected' : '' }}>
                                    E-Wallet
                                </option>
                            </select>

                            @error('payment_method')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="proof_image" class="form-label">
                                Bukti Pembayaran
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="file"
                                name="proof_image"
                                id="proof_image"
                                class="form-control @error('proof_image') is-invalid @enderror"
                                accept=".jpg,.jpeg,.png,.webp"
                                required
                            >

                            <div class="form-text">
                                Format JPG, JPEG, PNG, atau WEBP.
                                Maksimal ukuran file 2 MB.
                            </div>

                            @error('proof_image')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <img
                                id="previewImage"
                                src="#"
                                alt="Preview bukti pembayaran"
                                class="img-fluid rounded border"
                                style="max-height: 250px; display: none;"
                            >
                        </div>

                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-1"></i>
                            Pastikan bukti pembayaran terlihat jelas.
                            Pembayaran akan diperiksa oleh admin.
                        </div>

                        <div class="d-flex flex-wrap gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-upload me-1"></i>
                                Kirim Bukti Pembayaran
                            </button>

                            <a
                                href="{{ route('customer.bookings.show', $booking->id) }}"
                                class="btn btn-secondary"
                            >
                                Kembali
                            </a>
                        </div>

                    </form>

                </div>
            </div>
        </div>

    </div>
</div>

<script>
document.getElementById('proof_image').addEventListener('change', function(event) {
    const file = event.target.files[0];
    const preview = document.getElementById('previewImage');

    if (file) {
        preview.src = URL.createObjectURL(file);
        preview.style.display = 'block';
    } else {
        preview.src = '#';
        preview.style.display = 'none';
    }
});
</script>
@endsection
