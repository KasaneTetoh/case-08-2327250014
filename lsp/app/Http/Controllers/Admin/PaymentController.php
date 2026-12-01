<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PaymentController extends Controller
{
    // Menampilkan seluruh pembayaran pelanggan.
    public function index()
    {
        $payments = Payment::with(['booking.user', 'booking.field'])
            ->latest()
            ->paginate(10);

        return view('admin.payments.index', compact('payments'));
    }

    // Menampilkan detail pembayaran.
    public function show(Payment $payment)
    {
        $payment->load(['booking.user', 'booking.field']);

        return view('admin.payments.show', compact('payment'));
    }

    // Menyetujui atau menolak pembayaran.
    public function updateStatus(Request $request, Payment $payment)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in(['approved', 'rejected']),
            ],
        ]);

        $result = DB::transaction(function () use ($payment, $validated) {
            $lockedPayment = Payment::whereKey($payment->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedPayment->status !== 'pending') {
                return false;
            }

            $lockedPayment->update([
                'status' => $validated['status'],
            ]);

            return true;
        });

        if (!$result) {
            return redirect()
                ->route('admin.payments.index')
                ->with('error', 'Pembayaran ini sudah diproses sebelumnya.');
        }

        $message = $validated['status'] === 'approved'
            ? 'Pembayaran berhasil disetujui.'
            : 'Pembayaran berhasil ditolak.';

        return redirect()
            ->route('admin.payments.index')
            ->with('success', $message);
    }
}
