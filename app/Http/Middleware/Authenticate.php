<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request; // <-- TAMBAHKAN BARIS INI

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo(Request $request): ?string
    {
        // PERBAIKAN: Ganti seluruh method ini dengan logika baru
        if (! $request->expectsJson()) {
            // Jika request menargetkan rute admin (yang berawalan 'admin.'),
            // arahkan ke halaman login admin.
            if ($request->routeIs('admin.*')) {
                return route('admin.login');
            }

            // Jika tidak, arahkan ke halaman login user biasa.
            return route('login');
        }
        
        return null;
    }
}