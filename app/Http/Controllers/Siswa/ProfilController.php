<?php

namespace App\Http\Controllers\Siswa;

use App\Models\User;
use App\Models\Siswa;
use Illuminate\Http\Request;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

/**
 * Controller untuk mengelola profil siswa
 * Menangani: tampilan profil, update data & foto, ubah password
 */
class ProfilController extends Controller
{
    /**
     * Menampilkan halaman profil siswa
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Cari data siswa berdasarkan user yang login
        $siswa = Siswa::where('user_id', auth()->id())->first();

        // Tampilkan view profil dengan data siswa
        return view('siswa.profil', compact('siswa'));
    }

    /**
     * Update data profil siswa
     * Bisa update: nama, NIS, kelas, alamat, no telp, foto, password
     *
     * @param Request $request - Data dari form profil
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request)
    {
        // Validasi semua input dengan pesan error custom
        $request->validate([
            'nama' => 'required|string|max:255',
            'nis' => 'required|string|max:20',
            'kelas' => 'nullable|string|max:50',
            'alamat' => 'nullable|string',
            'no_telp' => 'nullable|string|max:20',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Max 2MB
            'password' => 'nullable|min:6|confirmed', // Harus sama dengan password_confirmation
        ], [
            'nama.required' => 'Nama lengkap wajib diisi',
            'nis.required' => 'NIS wajib diisi',
            'foto.image' => 'File harus berupa gambar',
            'foto.mimes' => 'Format foto harus: jpeg, png, jpg, atau gif',
            'foto.max' => 'Ukuran foto maksimal 2MB',
            'password.min' => 'Password minimal 6 karakter',
            'password.confirmed' => 'Konfirmasi password tidak cocok',
        ]);

        // Cari atau buat data siswa baru
        // firstOrCreate: cari dulu, jika tidak ada buat baru
        $siswa = Siswa::firstOrCreate(
            ['user_id' => auth()->id()], // Cari berdasarkan user_id
            ['nis' => $request->nis, 'nama' => $request->nama] // Data default jika buat baru
        );

        // ========================================
        // UPLOAD FOTO (jika ada file foto baru)
        // ========================================
        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($siswa->foto && Storage::disk('public')->exists($siswa->foto)) {
                Storage::disk('public')->delete($siswa->foto);
            }

            // Simpan foto baru dengan nama unik
            $file = $request->file('foto');
            $filename = 'siswa_' . auth()->id() . '_' . time() . '.' . $file->getClientOriginalExtension();
            $fotoPath = $file->storeAs('foto-siswa', $filename, 'public');

            // Set path foto ke model siswa
            $siswa->foto = $fotoPath;
        }

        // Update data siswa di database
        $siswa->update([
            'nama' => $request->nama,
            'nis' => $request->nis,
            'kelas' => $request->kelas,
            'alamat' => $request->alamat,
            'no_telp' => $request->no_telp,
        ]);

        // ========================================
        // UPDATE PASSWORD (jika diisi)
        // ========================================
        if ($request->filled('password')) {
            auth()->user()->update([
                'password' => Hash::make($request->password) // Hash password sebelum disimpan
            ]);
        }

        // Update nama di tabel users agar sinkron
        auth()->user()->update([
            'name' => $request->nama
        ]);

        // Redirect ke halaman profil dengan pesan sukses
        return redirect()->route('siswa.profil')
            ->with('success', 'Profil berhasil diperbarui!');
    }
}
