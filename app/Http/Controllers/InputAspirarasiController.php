//

//namespace App\Http\Controllers;

//use App\Models\InputAspirasi;
//use App\Models\Kategori;
//use Illuminate\Http\Request;
//use Illuminate\Support\Facades\Auth;

//class InputAspirasiController extends Controller
//{
    // ADMIN - Lihat semua
  //  public function indexAdmin()
   // {
     //   $inputAspirasis = InputAspirasi::with(['kategori', 'siswa.user'])->latest()->get();
       // return view('admin.input-aspirasi.index', compact('inputAspirasis'));
    //}

    // ADMIN - Hapus
    //public function destroyAdmin(InputAspirasi $inputAspirasi)
    //{
      //  $inputAspirasi->delete();
        //return redirect()->route('admin.input-aspirasi.index')
          //  ->with('success', 'Laporan berhasil dihapus!');
    //}

    // SISWA - Lihat milik sendiri
    //public function indexSiswa()
    //{
      //  $inputAspirasis = InputAspirasi::with('kategori')
        //    ->where('siswa_id', Auth::user()->siswa->id)
          //  ->latest()
            //->get();
        //return view('siswa.input-aspirasi.index', compact('inputAspirasis'));
    //}

    // SISWA - Form tambah
    //public function create()
    //{
      //  $kategoris = Kategori::all();
        //return view('siswa.input-aspirasi.create', compact('kategoris'));
    //}

    // SISWA - Simpan
    //public function store(Request $request)
    //{
      //  $request->validate([
        //    'kategori_id' => 'required|exists:kategoris,id',
          //  'lokasi' => 'required|max:50',
            //'keluhan' => 'required|max:255'
        //]);

//        InputAspirasi::create([
  //          'siswa_id' => Auth::user()->siswa->id,
    //        'kategori_id' => $request->kategori_id,
      //      'lokasi' => $request->lokasi,
        //    'keluhan' => $request->keluhan
        //]);

        //return redirect()->route('siswa.input-aspirasi.index')
          //  ->with('success', 'Laporan berhasil dikirim!');
    //}

    // SISWA - Form edit
   // public function edit(InputAspirasi $inputAspirasi)
    //{
      //  if ($inputAspirasi->siswa_id != Auth::user()->siswa->id) {
        //    return redirect()->route('siswa.input-aspirasi.index')
          //      ->with('error', 'Anda tidak berhak mengubah laporan ini!');
        //}

        //$kategoris = Kategori::all();
        //return view('siswa.input-aspirasi.edit', compact('inputAspirasi', 'kategoris'));
    //}

    // SISWA - Update
    //public function update(Request $request, InputAspirasi $inputAspirasi)
    //{
      //  if ($inputAspirasi->siswa_id != Auth::user()->siswa->id) {
        //    return redirect()->route('siswa.input-aspirasi.index')
          //      ->with('error', 'Anda tidak berhak mengubah laporan ini!');
        //}

        //$request->validate([
          //  'kategori_id' => 'required|exists:kategoris,id',
            //'lokasi' => 'required|max:50',
            //'keluhan' => 'required|max:255'
        //]);

        //$inputAspirasi->update($request->only(['kategori_id', 'lokasi', 'keluhan']));

       // return redirect()->route('siswa.input-aspirasi.index')
         //   ->with('success', 'Laporan berhasil diubah!');
    //}

    // SISWA - Hapus
    //public function destroy(InputAspirasi $inputAspirasi)
    //{
      //  if ($inputAspirasi->siswa_id != Auth::user()->siswa->id) {
        //    return redirect()->route('siswa.input-aspirasi.index')
          //      ->with('error', 'Anda tidak berhak menghapus laporan ini!');
        //}

        //$inputAspirasi->delete();

        //return redirect()->route('siswa.input-aspirasi.index')
          //  ->with('success', 'Laporan berhasil dihapus!');
    //}
//}
