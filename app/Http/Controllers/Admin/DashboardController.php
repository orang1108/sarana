<?php

namespace App\Http\Controllers\Admin;

use App\Models\Aspirasi;
use App\Http\Controllers\Controller;

/**
 * Controller untuk dashboard admin
 * Menampilkan statistik aspirasi (total, pending, proses, selesai)
 */
class DashboardController extends Controller
{
    /**
     * Menampilkan halaman dashboard admin
     * Dengan statistik jumlah aspirasi berdasarkan status
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Hitung total semua aspirasi
        $totalAspirasi = Aspirasi::count();

        // Hitung jumlah aspirasi yang masih pending (belum ditangani)
        $pending = Aspirasi::where('status', 'pending')->count();

        // Hitung jumlah aspirasi yang sedang diproses
        $proses = Aspirasi::where('status', 'proses')->count();

        // Hitung jumlah aspirasi yang sudah selesai
        $selesai = Aspirasi::where('status', 'selesai')->count();

        // Kirim semua data statistik ke view dashboard
        return view('admin.dashboard', compact('totalAspirasi', 'pending', 'proses', 'selesai'));
    }
}
