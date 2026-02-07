<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

/**
 * Controller untuk mengelola profil admin
 * Menangani: tampilan profil, update data & foto, ubah password
 */
class ProfilAdminController extends Controller
{
    /**
     * Menampilkan halaman profil admin
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Ambil data user admin yang sedang login
        $admin = auth()->user();

        // Tampilkan view profil dengan data admin
        return view('admin.profil', compact('admin'));
    }

    /**
     * Update data profil admin
     * Bisa update: nama, email, no telp, foto, password
     *
     * @param Request $request - Data dari form profil
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request)
    {
        // Validasi semua input dengan pesan error custom
        // Email harus unique kecuali untuk user ini sendiri
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . auth()->id(), // Ignore email user ini
            'no_telp' => 'nullable|string|max:20',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Max 2MB
            'password' => 'nullable|min:6|confirmed', // Harus sama dengan password_confirmation
        ], [
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah digunakan akun lain',
        ]);

        // Ambil data user yang sedang login
        $user = auth()->user();

        // ========================================
        // UPLOAD FOTO (jika ada file foto baru)
        // ========================================
        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($user->foto && Storage::disk('public')->exists($user->foto)) {
                Storage::disk('public')->delete($user->foto);
            }

            // Simpan foto baru dengan nama unik
            $file = $request->file('foto');
            // Format nama: admin_1_1234567890.jpg
            $filename = 'admin_' . auth()->id() . '_' . time() . '.' . $file->getClientOriginalExtension();
            // Simpan ke folder foto-admin di storage/app/public/
            $fotoPath = $file->storeAs('foto-admin', $filename, 'public');

            // Set path foto ke model user (akan disimpan ke database)
            $user->foto = $fotoPath;
        }

        // ========================================
        // UPDATE DATA USER
        // ========================================
        $user->name = $request->name;      // Update nama
        $user->no_telp = $request->no_telp; // Update nomor telepon

        // ========================================
        // UPDATE PASSWORD (jika diisi)
        // ========================================
        if ($request->filled('password')) {
            // Hash password sebelum disimpan ke database
            $user->password = Hash::make($request->password);
        }

        // Simpan semua perubahan ke database
        // Foto, nama, no_telp, dan password (jika ada) akan tersimpan PERMANEN
        $user->save();

        // Redirect ke halaman profil dengan pesan sukses
        return redirect()->route('admin.profil')
            ->with('success', 'Profil berhasil diperbarui!');
    }
}
