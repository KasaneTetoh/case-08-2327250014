<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['user', 'field'])
            ->latest()
            ->paginate(10);

        return view('admin.bookings.index', compact('bookings'));
    }

    public function show(Booking $booking)
    {
        $booking->load(['user', 'field', 'payment']);

        return view('admin.bookings.show', compact('booking'));
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in(['approved', 'rejected']),
            ],
        ]);

        if ($booking->status !== 'pending') {
            return back()->with(
                'error',
                'Booking ini sudah diproses sebelumnya.'
            );
        }

        // Periksa kembali bentrok jadwal sebelum menyetujui.
        if ($validated['status'] === 'approved') {
            $conflict = Booking::where('field_id', $booking->field_id)
                ->where('booking_date', $booking->booking_date)
                ->where('id', '!=', $booking->id)
                ->where('status', 'approved')
                ->where('start_time', '<', $booking->end_time)
                ->where('end_time', '>', $booking->start_time)
                ->exists();

            if ($conflict) {
                return back()->with(
                    'error',
                    'Jadwal sudah digunakan oleh booking lain yang disetujui.'
                );
            }
        }

        $booking->update([
            'status' => $validated['status'],
        ]);

        $message = $validated['status'] === 'approved'
            ? 'Booking berhasil disetujui.'
            : 'Booking berhasil ditolak.';

        return redirect()
            ->route('admin.bookings.index')
            ->with('success', $message);
    }
}
