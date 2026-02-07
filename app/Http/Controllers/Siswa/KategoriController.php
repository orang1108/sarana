<?php

namespace App\Http\Controllers\Siswa;

use App\Models\Kategori;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;


class KategoriController extends Controller
{
    public function index()
    {
        $kategoris = Kategori::all();
        return view('admin.kategori.index', compact('kategoris'));
    }

    public function store(Request $request)
    {
      $request->validate([
            'nama' => 'required|unique:kategoris,nama'
        ]);

        Kategori::create([
            'nama' => $request->nama
        ]);

        return back()->with('success', 'Kategori berhasil ditambahkan');
    }
}
