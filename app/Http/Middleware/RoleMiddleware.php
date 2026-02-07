<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware untuk membatasi akses berdasarkan role user
 * Mencegah admin mengakses halaman siswa dan sebaliknya
 */
class RoleMiddleware
{
    /**
     * Handle request dan cek apakah user punya role yang sesuai
     *
     * @param Request $request - HTTP request
     * @param Closure $next - Lanjutkan ke request berikutnya
     * @param string $role - Role yang dibutuhkan (admin/siswa)
     * @return Response
     */
    public function handle(Request $request, Closure $next, $role)
    {
        // Cek apakah user sudah login
        if (!Auth::check()) {
            // Jika belum login, redirect ke halaman login
            return redirect('/login');
        }

        // Cek apakah role user sesuai dengan role yang dibutuhkan
        if (Auth::user()->role !== $role) {
            // Jika tidak sesuai, tampilkan error 403 Forbidden
            abort(403);
        }

        // Jika sudah login dan role sesuai, lanjutkan request
        return $next($request);
    }
}
