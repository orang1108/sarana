<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;

/**
 * Controller untuk mengelola autentikasi user
 * Menangani: login, logout
 */
class AuthController extends Controller
{
    /**
     * Menampilkan halaman form login
     *
     * @return \Illuminate\View\View
     */
    public function loginForm()
    {
        return view('auth.login');
    }

    /**
     * Proses login user
     * Redirect berdasarkan role (admin/siswa)
     *
     * @param Request $request - Email dan password dari form
     * @return \Illuminate\Http\RedirectResponse
     */
    public function login(Request $request)
    {
        // Validasi input login dengan pesan error custom
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'password.required' => 'Password wajib diisi',
        ]);

        // Coba login dengan kredensial yang diberikan
        if (Auth::attempt($credentials)) {
            // Regenerate session untuk keamanan (mencegah session fixation)
            $request->session()->regenerate();

            // Ambil data user yang berhasil login
            $user = Auth::user();

            // Redirect berdasarkan role user
            if ($user->role === 'admin') {
                return redirect()->intended('/admin/dashboard');
            } elseif ($user->role === 'siswa') {
                return redirect()->intended('/siswa/dashboard');
            }

            // Default redirect jika role tidak dikenali
            return redirect('/');
        }

        // Jika login gagal, kembali ke form dengan error
        return back()->withErrors([
            'email' => 'Email atau password salah',
        ])->withInput(); // Pertahankan input email
    }

    /**
     * Proses logout user
     * Hapus session dan redirect ke login
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout(Request $request)
    {
        // Logout user dari sistem
        Auth::logout();

        // Invalidate session yang ada
        $request->session()->invalidate();

        // Regenerate CSRF token untuk keamanan
        $request->session()->regenerateToken();

        // Redirect ke halaman login
        return redirect('/login');
    }
}
