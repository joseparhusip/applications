<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Providers\RouteServiceProvider;

class AuthenticatedSessionController extends Controller
{
    /**
     * Menampilkan halaman login untuk admin.
     */
    public function create()
    {
        return view('admin.auth.login');
    }

    /**
     * Menangani request login dari admin.
     */
    public function store(Request $request)
    {
        // 1. Validasi input
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        // 2. Coba untuk mengotentikasi user
        if (Auth::attempt($credentials)) {
            
            // 3. CEK ROLE SETELAH BERHASIL LOGIN
            if (Auth::user()->role === 'admin') {
                $request->session()->regenerate();
                // Jika admin, arahkan ke dashboard admin
                return redirect()->intended(route('admin.dashboard'));
            }
            
            // Jika berhasil login TAPI BUKAN ADMIN, langsung logout lagi
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withErrors([
                'email' => 'Akses ditolak. Akun Anda bukan akun admin.',
            ])->onlyInput('email');
        }

        // 4. Jika email/password salah
        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    /**
     * Menangani proses logout admin.
     */
    public function destroy(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Arahkan kembali ke halaman login admin
        return redirect()->route('admin.login');
    }
}