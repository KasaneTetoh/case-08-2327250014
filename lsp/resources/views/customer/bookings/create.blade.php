@extends('layouts.app')

@section('content')
<div class="container py-4">

    <div class="mb-4">
        <h3 class="fw-bold">Booking Lapangan</h3>
        <p class="text-muted">
            Pilih lapangan dan tentukan jadwal bermain Anda.
        </p>
    </div>

    @if ($fields->isEmpty())
        <div class="alert alert-warning">
            Belum ada lapangan yang aktif untuk dipesan.
        </div>

        <a href="{{ route('customer.dashboard') }}"
           class="btn btn-secondary">
            Kembali ke Dashboard
        </a>
    @else

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">

                <form action="{{ route('customer.bookings.store') }}"
                      method="POST">

                    @csrf

                    <div class="mb-3">
                        <label for="field_id" class="form-label">
                            Pilih Lapangan
                            <span class="text-danger">*</span>
                        </label>

                        <select
                            name="field_id"
                            id="field_id"
                            class="form-select @error('field_id') is-invalid @enderror"
                            required
                        >
                            <option value="">-- Pilih Lapangan --</option>

                            @foreach ($fields as $field)
                                <option
                                    value="{{ $field->id }}"
                                    data-price="{{ $field->price_per_hour }}"
                                    {{ old('field_id') == $field->id ? 'selected' : '' }}
                                >
                                    {{ $field->field_name }}
                                    - Rp {{ number_format($field->price_per_hour, 0, ',', '.') }}/jam
                                </option>
                            @endforeach
                        </select>

                        @error('field_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div id="fieldPreview" class="mb-4" hidden>
                        <div class="row g-3 align-items-center">
                            <div class="col-md-4" id="fieldImageContainer" hidden>
                                <img id="fieldImage"
                                     src=""
                                     alt="Gambar lapangan"
                                     class="img-fluid rounded"
                                     style="max-height: 180px; width: 100%; object-fit: cover;">
                            </div>

                            <div class="col">
                                <h5 id="fieldName" class="fw-bold mb-1"></h5>
                                <p class="text-muted mb-0">
                                    Harga:
                                    <strong id="fieldPrice"></strong>
                                    /jam
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="booking_date" class="form-label">
                            Tanggal Booking
                            <span class="text-danger">*</span>
                        </label>

                        <input
                            type="date"
                            name="booking_date"
                            id="booking_date"
                            class="form-control @error('booking_date') is-invalid @enderror"
                            value="{{ old('booking_date') }}"
                            min="{{ now()->toDateString() }}"
                            required
                        >

                        @error('booking_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="start_time" class="form-label">
                                Jam Mulai
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="time"
                                name="start_time"
                                id="start_time"
                                class="form-control @error('start_time') is-invalid @enderror"
                                value="{{ old('start_time') }}"
                                required
                            >

                            @error('start_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="end_time" class="form-label">
                                Jam Selesai
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="time"
                                name="end_time"
                                id="end_time"
                                class="form-control @error('end_time') is-invalid @enderror"
                                value="{{ old('end_time') }}"
                                required
                            >

                            @error('end_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="alert alert-info">
                        <div class="d-flex justify-content-between">
                            <span>Durasi:</span>
                            <strong id="duration">0 jam</strong>
                        </div>

                        <div class="d-flex justify-content-between mt-2">
                            <span>Estimasi Total:</span>
                            <strong id="totalPrice">Rp 0</strong>
                        </div>

                        <small class="d-block mt-2">
                            Total akhir dihitung kembali oleh server.
                        </small>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-calendar-check me-1"></i>
                            Kirim Booking
                        </button>

                        <a href="{{ route('customer.bookings.index') }}"
                           class="btn btn-secondary">
                            Kembali
                        </a>
                    </div>

                </form>
            </div>
        </div>
    @endif

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const fieldSelect = document.getElementById('field_id');
    const bookingDate = document.getElementById('booking_date');
    const startTime = document.getElementById('start_time');
    const endTime = document.getElementById('end_time');

    const fieldPreview = document.getElementById('fieldPreview');
    const fieldImageContainer = document.getElementById('fieldImageContainer');
    const fieldImage = document.getElementById('fieldImage');
    const fieldName = document.getElementById('fieldName');
    const fieldPrice = document.getElementById('fieldPrice');

    const durationText = document.getElementById('duration');
    const totalPriceText = document.getElementById('totalPrice');

    const rupiah = new Intl.NumberFormat('id-ID');

    function updateField() {
        const option = fieldSelect.selectedOptions[0];

        if (!option || !option.value) {
            fieldPreview.hidden = true;
            return;
        }

        const price = Number(option.dataset.price || 0);

        fieldPreview.hidden = false;
        fieldName.textContent = option.text.split(' - ')[0].trim();
        fieldPrice.textContent = 'Rp ' + rupiah.format(price);

        // Gambar diambil dari data lapangan yang dikirim controller.
        const selectedField = @json($fields->map(fn ($field) => [
            'id' => $field->id,
            'image' => $field->image,
        ])->values());

        const fieldData = selectedField.find(
            item => String(item.id) === option.value
        );

        if (fieldData && fieldData.image) {
            fieldImage.src = '/storage/' + fieldData.image;
            fieldImageContainer.hidden = false;
        } else {
            fieldImageContainer.hidden = true;
            fieldImage.removeAttribute('src');
        }

        updateTotal();
    }

    function updateTotal() {
        const option = fieldSelect.selectedOptions[0];
        const price = option && option.value
            ? Number(option.dataset.price || 0)
            : 0;

        if (!startTime.value || !endTime.value) {
            durationText.textContent = '0 jam';
            totalPriceText.textContent = 'Rp 0';
            return;
        }

        const start = startTime.value.split(':');
        const end = endTime.value.split(':');

        const startMinutes = Number(start[0]) * 60 + Number(start[1]);
        const endMinutes = Number(end[0]) * 60 + Number(end[1]);

        const difference = endMinutes - startMinutes;

        if (difference <= 0) {
            durationText.textContent = 'Jadwal tidak valid';
            totalPriceText.textContent = 'Rp 0';
            return;
        }

        const hours = difference / 60;
        const total = price * hours;

        durationText.textContent = hours + ' jam';
        totalPriceText.textContent = 'Rp ' + rupiah.format(total);
    }

    fieldSelect.addEventListener('change', updateField);
    startTime.addEventListener('change', updateTotal);
    endTime.addEventListener('change', updateTotal);

    updateField();
    updateTotal();
});
</script>
@endsection
