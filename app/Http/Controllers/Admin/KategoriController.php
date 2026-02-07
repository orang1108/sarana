<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;

/**
 * Controller untuk mengelola kategori aspirasi di admin panel
 * Menangani: daftar kategori, tambah kategori, hapus kategori
 */
class KategoriController extends Controller
{
    /**
     * Menampilkan daftar semua kategori
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Ambil semua data kategori dari database
        $kategoris = Kategori::all();

        // Tampilkan view daftar kategori
        return view('admin.kategori.index', compact('kategoris'));
    }

    /**
     * Menyimpan kategori baru ke database
     * Nama kategori harus unik (tidak boleh duplikat)
     *
     * @param Request $request - Nama kategori dari form
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // Validasi: nama wajib diisi dan harus unik di tabel kategoris
        $request->validate([
            'nama' => 'required|unique:kategoris,nama'
        ]);

        // Simpan kategori baru ke database
        Kategori::create([
            'nama' => $request->nama
        ]);

        // Redirect kembali dengan pesan sukses
        return back()->with('success', 'Kategori berhasil ditambahkan');
    }

    /**
     * Hapus kategori dari database
     * OPSIONAL: Cek apakah kategori masih digunakan aspirasi
     *
     * @param int $id - ID kategori yang akan dihapus
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        // Cari kategori berdasarkan ID
        $kategori = Kategori::findOrFail($id);

        // OPSIONAL (untuk keamanan): Cek apakah kategori masih dipakai
        // Jika masih ada aspirasi yang menggunakan kategori ini, batalkan penghapusan
        if ($kategori->aspirasis()->count() > 0) {
            return redirect()->back()
                ->with('error', 'Kategori tidak bisa dihapus karena masih digunakan aspirasi.');
        }

        // Hapus kategori dari database
        $kategori->delete();

        // Redirect dengan pesan sukses
        return redirect()->back()
            ->with('success', 'Kategori berhasil dihapus.');
    }
}
