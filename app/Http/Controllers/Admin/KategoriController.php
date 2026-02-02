<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;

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

    public function destroy($id)
{
    $kategori = Kategori::findOrFail($id);

    // OPSIONAL (aman): cek apakah kategori dipakai aspirasi
    if ($kategori->aspirasis()->count() > 0) {
        return redirect()->back()
            ->with('error', 'Kategori tidak bisa dihapus karena masih digunakan aspirasi.');
    }

    $kategori->delete();

    return redirect()->back()
        ->with('success', 'Kategori berhasil dihapus.');
}

}
