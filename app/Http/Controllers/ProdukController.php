<?php
namespace App\Http\Controllers;
use App\Models\Produk;
use App\Models\Komentar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class ProdukController extends Controller {
    public function index() {
        $produks = Produk::with('komentars.user')->get();
        return view('produk.index', compact('produks'));
    }

    public function store(Request $request) {
        $request->validate([
            'nama_produk' => 'required',
            'harga' => 'required|numeric',
            'deskripsi' => 'nullable',
            'gambar' => 'required|image|mimes:jpeg,png,jpg|max:2048'
        ]);
        $path = $request->file('gambar')->store('produk', 'public');
        Produk::create([
            'nama_produk' => $request->nama_produk,
            'harga' => $request->harga,
            'deskripsi' => $request->deskripsi,
            'gambar' => $path
        ]);
        return redirect()->back()->with('success', 'Produk berhasil ditambah!');
    }

    public function update(Request $request, $id) {
        $p = Produk::findOrFail($id);
        $p->update($request->only(['nama_produk', 'harga', 'deskripsi']));
        if ($request->hasFile('gambar')) {
            Storage::disk('public')->delete($p->gambar);
            $p->gambar = $request->file('gambar')->store('produk', 'public');
            $p->save();
        }
        return redirect()->back()->with('success', 'Produk diperbarui!');
    }

    public function destroy($id) {
        $p = Produk::findOrFail($id);
        if($p->gambar) { Storage::disk('public')->delete($p->gambar); }
        $p->delete();
        return redirect()->back();
    }

    public function storeKomentar(Request $request, $id) {
        Komentar::create(['user_id' => Auth::id(), 'produk_id' => $id, 'isi_komentar' => $request->isi_komentar]);
        return redirect()->back();
    }
}
