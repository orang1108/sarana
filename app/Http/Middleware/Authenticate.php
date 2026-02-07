<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;

/**
 * Middleware untuk autentikasi user
 * Memastikan user sudah login sebelum mengakses halaman tertentu
 */
class Authenticate extends Middleware
{
    /**
     * Tentukan kemana user diarahkan jika belum login
     *
     * @param \Illuminate\Http\Request $request
     * @return string|null - Route untuk redirect
     */
    protected function redirectTo($request)
    {
        // Jika request bukan JSON (misalnya dari browser)
        if (! $request->expectsJson()) {
            // Redirect ke halaman login
            return route('login');
        }
    }
}
