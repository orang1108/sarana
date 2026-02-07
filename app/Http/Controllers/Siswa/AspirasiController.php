<?php

namespace App\Http\Controllers\Siswa;

use App\Models\Aspirasi;
use App\Models\Kategori;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;


/**
 * Controller untuk mengelola aspirasi siswa
 * Menangani: pembuatan, penyimpanan, dan riwayat aspirasi
 */
class AspirasiController extends Controller
{
    /**
     * Menampilkan form input aspirasi baru
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        // Ambil semua kategori untuk dropdown
        $kategoris = Kategori::all();

        // Tampilkan view form input aspirasi dengan data kategori
        return view('siswa.aspirasi.create', compact('kategoris'));
    }

    /**
     * Menyimpan aspirasi baru ke database
     *
     * @param Request $request - Data dari form input
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // Validasi input dari form
        $request->validate([
            'pelapor'     => 'required|string|max:100',      // Nama pelapor wajib diisi
            'kategori_id' => 'required|exists:kategoris,id', // Kategori harus valid
            'lokasi'      => 'required|string|max:50',       // Lokasi kejadian
            'keterangan'  => 'required|string',              // Detail keluhan
        ]);

        // Cari data siswa berdasarkan user yang sedang login
        // firstOrFail() akan error 404 jika siswa tidak ditemukan
        $siswa = \App\Models\Siswa::where('user_id', auth()->id())->firstOrFail();

        // Simpan data aspirasi ke database
        \App\Models\Aspirasi::create([
            'siswa_id'    => $siswa->id,           // ID siswa dari tabel siswas
            'nis'         => $siswa->nis,          // NIS siswa
            'pelapor'     => $request->pelapor,    // Nama pelapor dari input form
            'kategori_id' => $request->kategori_id,// ID kategori yang dipilih
            'lokasi'      => $request->lokasi,     // Lokasi kejadian
            'keterangan'  => $request->keterangan, // Detail keluhan
            'status'      => 'pending',            // Status default: pending
        ]);

        // Redirect kembali ke halaman form dengan pesan sukses
        return redirect()->route('siswa.aspirasi.create')
            ->with('success', 'Aspirasi berhasil dikirim!');
    }

    /**
     * Menampilkan riwayat aspirasi siswa dengan fitur filter
     *
     * @param Request $request - Parameter filter (status, tanggal)
     * @return \Illuminate\View\View
     */
    public function history(Request $request)
    {
        // Ambil NIS siswa yang sedang login
        $nis = auth()->user()->siswa->nis;

        // Mulai query dengan eager loading kategori
        $query = Aspirasi::with('kategori')
            ->where('nis', $nis); // Filter hanya aspirasi milik siswa ini

        // 🔍 FILTER STATUS (jika ada parameter status)
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // 📅 FILTER TANGGAL (jika kedua tanggal diisi)
        if ($request->filled('tanggal_mulai') && $request->filled('tanggal_selesai')) {
            $query->whereBetween('created_at', [
                $request->tanggal_mulai . ' 00:00:00', // Awal hari
                $request->tanggal_selesai . ' 23:59:59', // Akhir hari
            ]);
        }

        // Ambil hasil query dan urutkan dari yang terbaru
        $aspirasis = $query->orderBy('created_at', 'desc')->get();

        // Tampilkan view riwayat dengan data aspirasi
        return view('siswa.aspirasi.history', compact('aspirasis'));
    }
}
