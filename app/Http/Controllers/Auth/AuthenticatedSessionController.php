<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Tampilkan halaman login Orang Tua / Wali Santri.
     */
    public function create(): View|RedirectResponse
    {
        // Jika sudah login sebagai orang tua, langsung ke dashboard ortu
        if (Auth::check() && Auth::user()->role !== 'admin') {
            return redirect()->route('dashboard');
        }

        // PERBAIKAN: Jika Admin sedang login tapi mencoba buka halaman login Ortu,
        // maka otomatis logout Admin tersebut agar halaman login Ortu bisa terbuka bersih.
        if (Auth::check() && Auth::user()->role === 'admin') {
            Auth::guard('web')->logout();
            request()->session()->invalidate();
            request()->session()->regenerateToken();
        }

        return view('auth.login');
    }

    /**
     * Proses login Orang Tua / Wali Santri.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        // Pastikan yang login bukan admin — halaman ini khusus Orang Tua
        if (Auth::user()->role === 'admin') {
            // Logout user admin yang mencoba masuk lewat form ortu
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            throw ValidationException::withMessages([
                'email' => 'Akun Administrator tidak bisa masuk dari halaman ini. Silakan gunakan halaman Login Administrator.',
            ]);
        }

        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    /**
     * Logout Orang Tua.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}