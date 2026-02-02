<?php

namespace App\Http\Controllers\Admin;

use App\Models\Aspirasi;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AspirasiController extends Controller
{
    public function index()
    {
        // Tampilkan SEMUA aspirasi yang belum selesai (pending & proses)
        $aspirasis = Aspirasi::with(['kategori','siswa.user'])
            ->whereIn('status', ['pending', 'proses']) // ⬅️ PERBAIKAN DI SINI
            ->orderBy('created_at','desc')
            ->get();

        return view('admin.aspirasi.index', compact('aspirasis'));
    }

    public function edit($id)
    {
        $aspirasi = Aspirasi::with(['kategori', 'siswa.user'])->findOrFail($id);
        return view('admin.aspirasi.edit', compact('aspirasi'));
    }

   public function storeFeedback(Request $request, $id)
{
    $request->validate([
        'status'   => 'required|in:pending,proses,selesai',
        'feedback' => 'nullable|string|max:1000',
    ]);

    $aspirasi = Aspirasi::findOrFail($id);

    // ⛔ CEGAH STATUS SELESAI TANPA FEEDBACK
    if ($request->status === 'selesai' && empty($request->feedback)) {
        return back()->withErrors([
            'feedback' => 'Feedback wajib diisi jika status selesai.'
        ]);
    }

    $aspirasi->status   = $request->status;
    $aspirasi->feedback = $request->feedback;
    $aspirasi->save();

    return redirect()->route('admin.aspirasi.index')
        ->with('success', 'Feedback berhasil disimpan!');
}


    public function histori()
    {
        // Histori hanya untuk yang SELESAI
    $aspirasis = Aspirasi::with(['kategori'])
        ->where('status', 'selesai')
        ->whereNotNull('feedback')   // ⬅️ KUNCI UTAMA
        ->where('feedback', '!=', '')// ⬅️ TAMBAHAN PENGAMAN
        ->orderBy('updated_at', 'desc')
        ->get();


        return view('admin.aspirasi.histori', compact('aspirasis'));
    }

    public function destroy($id)
    {
        $aspirasi = Aspirasi::findOrFail($id);
        $aspirasi->delete();

        return redirect()->route('admin.aspirasi.index')
            ->with('success', 'Aspirasi berhasil dihapus!');
    }
}
