<?php

namespace App\Http\Controllers;

use App\Models\Aspirasi;
use App\Models\Kategori;
use Illuminate\Http\Request;

class AspirasiController extends Controller
{
    public function create()
    {
        $kategoris = Kategori::all();
        return view('siswa.aspirasi.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
         $request->validate([
        'pelapor'     => 'required|string|max:100',
        'kategori_id' => 'required|exists:kategoris,id',
        'lokasi'      => 'required|string|max:50',
        'keterangan'  => 'required|string',
    ]);
        $siswa = \App\Models\Siswa::where('user_id', auth()->id())->firstOrFail();

    \App\Models\Aspirasi::create([
        'siswa_id'    => $siswa->id,
        'nis'         => $siswa->nis,
        'pelapor'     => $request->pelapor, // 🔥 INI DARI INPUT
        'kategori_id' => $request->kategori_id,
        'lokasi'      => $request->lokasi,
        'keterangan'  => $request->keterangan,
        'status'      => 'pending',
    ]);


        return redirect()->route('siswa.aspirasi.create')
            ->with('success', 'Aspirasi berhasil dikirim!');
    }

    public function history()
    {
        $nis = auth()->user()->siswa->nis ?? '';
        $aspirasis = Aspirasi::with('kategori')
            ->where('nis', $nis)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('siswa.aspirasi.history', compact('aspirasis'));
    }
}
