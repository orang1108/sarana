<?php

namespace App\Http\Controllers\Admin;

use App\Models\Aspirasi;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        $totalAspirasi = Aspirasi::count();
        $pending = Aspirasi::where('status', 'pending')->count();
        $proses = Aspirasi::where('status', 'proses')->count();
        $selesai = Aspirasi::where('status', 'selesai')->count();

        return view('admin.dashboard', compact('totalAspirasi', 'pending', 'proses', 'selesai'));
    }
}
