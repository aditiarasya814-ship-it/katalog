<?php
namespace App\Http\Controllers;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller {
    public function index() {
        return view('produk.index', ['produks' => Produk::all()]);
    }
    public function store(Request $request) {
        $request->validate([
            'nama_produk' => 'required',
            'harga' => 'required|numeric',
            'gambar' => 'image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $data = $request->all();
        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('produk', 'public');
        }

        Produk::create($data);
        return redirect()->back()->with('success', 'Produk berhasil ditambah!');
    }
    public function destroy($id) {
        $p = Produk::findOrFail($id);
        if($p->gambar) { Storage::disk('public')->delete($p->gambar); }
        $p->delete();
        return redirect()->back();
    }
}
