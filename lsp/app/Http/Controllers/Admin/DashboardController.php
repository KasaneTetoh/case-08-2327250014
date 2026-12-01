<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Field;
use App\Models\Booking;
use App\Models\Payment;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'totalCustomers' => User::where('role', 'customer')->count(),

            'pendingRegistrations' => User::where('role', 'customer')
                ->where('registration_status', 'pending')
                ->count(),

            'totalFields' => Field::count(),

            'activeFields' => Field::where('is_active', true)->count(),

            'totalBookings' => Booking::count(),

            'pendingBookings' => Booking::where('status', 'pending')->count(),

            'pendingPayments' => Payment::where('status', 'pending')->count(),
        ];

        $recentBookings = Booking::with(['user', 'field'])
            ->latest()
            ->take(6)
            ->get();

        $recentPayments = Payment::with([
            'booking.user',
            'booking.field'
        ])
            ->latest()
            ->take(6)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'recentBookings',
            'recentPayments'
        ));
    }

    public function data()
{
    $stats = [
        'totalCustomers' => \App\Models\User::where('role', 'customer')->count(),

        'pendingRegistrations' => \App\Models\User::where('role', 'customer')
            ->where('registration_status', 'pending')
            ->count(),

        'totalFields' => \App\Models\Field::count(),

        'activeFields' => \App\Models\Field::where('is_active', true)->count(),

        'totalBookings' => \App\Models\Booking::count(),

        'pendingBookings' => \App\Models\Booking::where('status', 'pending')->count(),

        'pendingPayments' => \App\Models\Payment::where('status', 'pending')->count(),
    ];

    $recentBookings = \App\Models\Booking::with(['user', 'field'])
        ->latest()
        ->take(6)
        ->get()
        ->map(function ($booking) {
            return [
                'id' => $booking->id,
                'customer' => $booking->user?->name ?? '-',
                'field' => $booking->field?->field_name ?? '-',
                'date' => \Carbon\Carbon::parse($booking->booking_date)->format('d-m-Y'),
                'start_time' => \Carbon\Carbon::parse($booking->start_time)->format('H:i'),
                'end_time' => \Carbon\Carbon::parse($booking->end_time)->format('H:i'),
                'total_price' => (float) $booking->total_price,
                'status' => $booking->status,
            ];
        });

    $recentPayments = \App\Models\Payment::with([
        'booking.user',
        'booking.field'
    ])
        ->latest()
        ->take(6)
        ->get()
        ->map(function ($payment) {
            return [
                'id' => $payment->id,
                'customer' => $payment->booking?->user?->name ?? '-',
                'field' => $payment->booking?->field?->field_name ?? '-',
                'method' => $payment->payment_method,
                'amount' => (float) $payment->amount,
                'status' => $payment->status,
            ];
        });

    return response()->json([
        'stats' => $stats,
        'recentBookings' => $recentBookings,
        'recentPayments' => $recentPayments,
        'updatedAt' => now()->format('H:i:s'),
    ]);
}
}
