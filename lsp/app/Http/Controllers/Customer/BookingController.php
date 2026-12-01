<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Field;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    // Menampilkan riwayat booking milik pelanggan.
    public function index(Request $request)
{
    $userId = $request->user()->id;

    $bookings = Booking::with('field')
        ->where('user_id', $userId)
        ->latest()
        ->paginate(10);

    return view('customer.bookings.index', compact('bookings'));
}
    // Menampilkan pilihan lapangan aktif.
    public function create()
    {
        $fields = Field::where('is_active', true)
            ->orderBy('field_name')
            ->get();

        return view('customer.bookings.create', compact('fields'));
    }

    // Menyimpan booking baru.
    public function store(Request $request)
    {
        $validated = $request->validate([
            'field_id' => ['required', 'exists:fields,id'],
            'booking_date' => ['required', 'date', 'after_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => [
                'required',
                'date_format:H:i',
                'after:start_time',
            ],
        ]);

        $userId = $request->user()->id;

$booking = DB::transaction(function () use ($validated, $userId) {

            // Pastikan lapangan tersedia dan aktif.
            $field = Field::where('is_active', true)
                ->whereKey($validated['field_id'])
                ->lockForUpdate()
                ->first();

            if (!$field) {
                throw ValidationException::withMessages([
                    'field_id' => 'Lapangan tidak ditemukan atau sedang tidak aktif.',
                ]);
            }

            // Periksa jadwal yang bertabrakan.
            $isBooked = Booking::where('field_id', $field->id)
                ->whereDate('booking_date', $validated['booking_date'])
                ->whereIn('status', ['pending', 'approved'])
                ->where('start_time', '<', $validated['end_time'])
                ->where('end_time', '>', $validated['start_time'])
                ->exists();

            if ($isBooked) {
                throw ValidationException::withMessages([
                    'start_time' => 'Jadwal tersebut sudah dipesan. Silakan pilih jam lain.',
                ]);
            }

            // Hitung durasi dan total harga di server.
            $start = strtotime($validated['start_time']);
            $end = strtotime($validated['end_time']);

            $durationMinutes = ($end - $start) / 60;

            $totalPrice = round(
                (float) $field->price_per_hour * ($durationMinutes / 60),
                2
            );

            return Booking::create([
                'user_id' => $userId,
                'field_id' => $field->id,
                'booking_date' => $validated['booking_date'],
                'start_time' => $validated['start_time'],
                'end_time' => $validated['end_time'],
                'total_price' => $totalPrice,
                'status' => 'pending',
            ]);
        });

        return redirect()
            ->route('customer.bookings.show', $booking->id)
            ->with('success', 'Booking berhasil dibuat dan menunggu verifikasi admin.');
    }

    // Menampilkan detail booking milik pelanggan.
    public function show(Request $request, Booking $booking)
{
    abort_unless(
        $booking->user_id == $request->user()->id,
        403
    );

    $booking->load(['field', 'payment']);

    return view('customer.bookings.show', compact('booking'));    
}

public function data(\Illuminate\Http\Request $request)
{
    $bookings = \App\Models\Booking::with('field')
        ->where('user_id', $request->user()->id)
        ->latest()
        ->get()
        ->map(function ($booking) {
            return [
                'id' => $booking->id,
                'field' => $booking->field?->field_name ?? '-',
                'date' => \Carbon\Carbon::parse($booking->booking_date)
                    ->format('d-m-Y'),
                'start_time' => \Carbon\Carbon::parse($booking->start_time)
                    ->format('H:i'),
                'end_time' => \Carbon\Carbon::parse($booking->end_time)
                    ->format('H:i'),
                'total_price' => (float) $booking->total_price,
                'status' => $booking->status,
            ];
        });

    return response()->json([
        'bookings' => $bookings,
        'updatedAt' => now()->format('H:i:s'),
    ]);
}

}
