<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CustomerMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user || $user->getAttribute('role') !== 'customer') {
            abort(403, 'Anda tidak memiliki akses ke halaman pelanggan.');
        }

        // Izinkan halaman status diakses tanpa redirect berulang
        if ($request->routeIs('customer.status')) {
            return $next($request);
        }

        $status = $user->getAttribute('registration_status');

        if ($status === 'pending') {
            return redirect()->route('customer.status')
                ->with('error', 'Akun kamu masih menunggu verifikasi admin.');
        }

        if ($status === 'rejected') {
            return redirect()->route('customer.status')
                ->with('error', 'Pendaftaran akun kamu ditolak.');
        }

        return $next($request);
    }
}
