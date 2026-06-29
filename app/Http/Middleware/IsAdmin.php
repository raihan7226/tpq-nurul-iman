<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class IsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && Auth::user()->role === 'admin') {
            return $next($request);
        }

        // Jika belum login sama sekali, arahkan ke login admin
        if (!Auth::check()) {
            return redirect()->route('admin.login')
                ->with('error', 'Silakan login sebagai Administrator terlebih dahulu.');
        }

        // Jika sudah login tapi bukan admin (orang tua mencoba akses admin)
        return redirect()->route('dashboard')
            ->with('error', 'Anda tidak memiliki akses ke halaman Administrator.');
    }
}
