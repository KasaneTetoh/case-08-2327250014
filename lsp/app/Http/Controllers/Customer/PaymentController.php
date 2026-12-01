<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    // Menampilkan form pembayaran.
    public function create(Request $request, Booking $booking)
{
    abort_unless(
        (int) $booking->user_id === (int) $request->user()->id,403);

        if ($booking->status !== 'approved') {
            return redirect()
                ->route('customer.bookings.show', $booking->id)
                ->with('error', 'Pembayaran hanya dapat dilakukan untuk booking yang disetujui.');
        }

        if ($booking->payment()->exists()) {
            return redirect()
                ->route('customer.bookings.show', $booking->id)
                ->with('error', 'Booking ini sudah memiliki data pembayaran.');
        }

        return view('customer.payments.create', compact('booking'));
    }

    // Menyimpan pembayaran dan bukti transfer.
    public function store(Request $request, Booking $booking)
    {
        abort_unless($booking->user_id === $request->user()->id, 403);

        if ($booking->status !== 'approved') {
            return back()->with(
                'error',
                'Booking belum disetujui sehingga belum dapat dibayar.'
            );
        }

        if ($booking->payment()->exists()) {
            return redirect()
                ->route('customer.bookings.show', $booking->id)
                ->with('error', 'Pembayaran untuk booking ini sudah pernah dikirim.');
        }

        $validated = $request->validate([
            'payment_method' => ['required', 'string', 'max:100'],
            'proof_image' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        $imagePath = $request->file('proof_image')
            ->store('payments', 'public');

        try {
            Payment::create([
                'booking_id' => $booking->id,
                'payment_method' => $validated['payment_method'],
                'amount' => $booking->total_price,
                'proof_image' => $imagePath,
                'status' => 'pending',
            ]);
        } catch (\Throwable $e) {
            Storage::disk('public')->delete($imagePath);
            throw $e;
        }

        return redirect()
            ->route('customer.bookings.show', $booking->id)
            ->with('success', 'Bukti pembayaran berhasil dikirim dan menunggu verifikasi admin.');
    }
}
