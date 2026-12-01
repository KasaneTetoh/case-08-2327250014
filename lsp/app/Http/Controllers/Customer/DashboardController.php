<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Field;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $bookings = $user->bookings()
            ->with('field', 'payment')
            ->latest()
            ->take(5)
            ->get();

        $totalBookings = $user->bookings()->count();

        $pendingBookings = $user->bookings()
            ->where('status', 'pending')
            ->count();

        $approvedBookings = $user->bookings()
            ->where('status', 'approved')
            ->count();

        $fields = Field::where('is_active', true)
            ->latest()
            ->take(3)
            ->get();

        return view('customer.dashboard', compact(
            'bookings',
            'totalBookings',
            'pendingBookings',
            'approvedBookings',
            'fields'
        ));
    }
}
