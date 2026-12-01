<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // Menampilkan daftar pendaftaran Customer
    public function index()
    {
        $users = User::where('role', 'customer')
            ->whereIn('registration_status', ['pending', 'approved', 'rejected'])
            ->latest()
            ->paginate(10);

        return view('admin.users.index', compact('users'));
    }

    // Menyetujui atau menolak pendaftaran Customer
    public function updateStatus(Request $request, User $user)
    {
        abort_unless($user->role === 'customer', 404);

        $validated = $request->validate([
            'registration_status' => ['required', 'in:approved,rejected'],
        ]);

        $user->update([
            'registration_status' => $validated['registration_status'],
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Status pendaftaran pengguna berhasil diperbarui.');
    }
}