<?php

namespace App\Http\Controllers\Admin;

use App\Models\Aspirasi;
use App\Models\Kategori;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

/**
 * Controller untuk mengelola aspirasi di panel admin
 * Menangani: daftar aspirasi, edit, feedback, histori, hapus
 */
class AspirasiController extends Controller
{
    /**
     * Menampilkan daftar aspirasi masuk (pending & proses)
     * Dengan fitur filter tanggal
     *
     * @param Request $request - Parameter filter tanggal
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        // Query aspirasi dengan eager loading kategori dan siswa
        $query = Aspirasi::with(['kategori','siswa.user'])
            ->whereIn('status', ['pending', 'proses']); // Hanya yang belum selesai

        // 📅 FILTER TANGGAL (jika kedua tanggal diisi)
        if ($request->filled('tanggal_mulai') && $request->filled('tanggal_selesai')) {
            $query->whereBetween('created_at', [
                $request->tanggal_mulai . ' 00:00:00', // Awal hari
                $request->tanggal_selesai . ' 23:59:59', // Akhir hari
            ]);
        }

        // Ambil hasil dan urutkan dari yang terbaru
        $aspirasis = $query->orderBy('created_at','desc')->get();

        // Tampilkan view daftar aspirasi masuk
        return view('admin.aspirasi.index', compact('aspirasis'));
    }

    /**
     * Menampilkan form edit aspirasi
     * Admin bisa lihat detail dan memberi feedback
     *
     * @param int $id - ID aspirasi
     * @return \Illuminate\View\View
     */
    public function edit($id)
    {
        // Cari aspirasi berdasarkan ID dengan relasi kategori dan siswa
        $aspirasi = Aspirasi::with(['kategori', 'siswa.user'])->findOrFail($id);

        // Tampilkan view form edit
        return view('admin.aspirasi.edit', compact('aspirasi'));
    }

    /**
     * Menyimpan feedback dan update status aspirasi
     * Feedback wajib jika status = selesai
     *
     * @param Request $request - Status dan feedback
     * @param int $id - ID aspirasi
     * @return \Illuminate\Http\RedirectResponse
     */
    public function storeFeedback(Request $request, $id)
    {
        // Validasi input
        $request->validate([
            'status'   => 'required|in:pending,proses,selesai', // Harus salah satu dari 3 status
            'feedback' => 'nullable|string|max:1000',
        ]);

        // Cari aspirasi berdasarkan ID
        $aspirasi = Aspirasi::findOrFail($id);

        // ⛔ CEGAH STATUS SELESAI TANPA FEEDBACK
        // Status selesai harus ada feedback
        if ($request->status === 'selesai' && empty($request->feedback)) {
            return back()->withErrors([
                'feedback' => 'Feedback wajib diisi jika status selesai.'
            ]);
        }

        // Update status dan feedback
        $aspirasi->status   = $request->status;
        $aspirasi->feedback = $request->feedback;
        $aspirasi->save();

        // Redirect ke daftar aspirasi masuk dengan pesan sukses
        return redirect()->route('admin.aspirasi.index')
            ->with('success', 'Feedback berhasil disimpan!');
    }

    /**
     * Menampilkan histori aspirasi yang sudah selesai
     * Dengan fitur filter tanggal
     *
     * @param Request $request - Parameter filter tanggal
     * @return \Illuminate\View\View
     */
    public function histori(Request $request)
    {
        // Query aspirasi yang sudah selesai
        $query = Aspirasi::with(['kategori', 'siswa.user'])
            ->where('status', 'selesai');

        // 📅 FILTER TANGGAL (berdasarkan updated_at)
        if ($request->filled('tanggal_mulai') && $request->filled('tanggal_selesai')) {
            $query->whereBetween('updated_at', [
                $request->tanggal_mulai . ' 00:00:00',
                $request->tanggal_selesai . ' 23:59:59',
            ]);
        }

        // Ambil hasil dan urutkan dari yang terbaru diselesaikan
        $aspirasis = $query->orderBy('updated_at', 'desc')->get();

        // Tampilkan view histori
        return view('admin.aspirasi.histori', compact('aspirasis'));
    }

    /**
     * Hapus kategori beserta semua aspirasi terkait
     * PERHATIAN: Ini akan menghapus data permanent!
     *
     * @param int $id - ID kategori
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        // Cari kategori berdasarkan ID
        $kategori = Kategori::findOrFail($id);

        // HAPUS SEMUA ASPIRASI YANG MENGGUNAKAN KATEGORI INI
        $kategori->aspirasis()->delete();

        // HAPUS KATEGORI
        $kategori->delete();

        // Redirect dengan pesan sukses
        return back()->with('success', 'Kategori & aspirasi terkait berhasil dihapus.');
    }
}
