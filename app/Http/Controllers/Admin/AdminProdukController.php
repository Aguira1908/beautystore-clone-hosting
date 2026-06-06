<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Brand;
use Illuminate\Http\Request;

class AdminProdukController extends Controller {

    public function index() {
        $produks = Produk::with('brand')->get();
        return view('admin.produk.index', compact('produks'));
    }

    public function create() {
        $brands = Brand::all();
        return view('admin.produk.create', compact('brands'));
    }

    public function store(Request $request) {
        $request->validate([
            'nama_produk' => 'required',
            'id_brand'    => 'required',
            'harga'       => 'required|numeric',
            'stok'        => 'required|integer',
        ]);

        $id = (Produk::max('id_produk') ?? 100) + 1;
        $gambar = 'default.png';

        if ($request->hasFile('gambar')) {
            $gambar = $request->file('gambar')->getClientOriginalName();
            $request->file('gambar')->move(public_path('images'), $gambar);
        }

        Produk::create([
            'id_produk'   => $id,
            'id_brand'    => $request->id_brand,
            'nama_produk' => $request->nama_produk,
            'harga'       => $request->harga,
            'stok'        => $request->stok,
            'gambar'      => $gambar,
        ]);

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function edit($id) {
        $produk = Produk::findOrFail($id);
        $brands = Brand::all();
        return view('admin.produk.edit', compact('produk', 'brands'));
    }

    public function update(Request $request, $id) {
        $produk = Produk::findOrFail($id);
        $gambar = $produk->gambar;

        if ($request->hasFile('gambar')) {
            $gambar = $request->file('gambar')->getClientOriginalName();
            $request->file('gambar')->move(public_path('images'), $gambar);
        }

        $produk->update([
            'id_brand'    => $request->id_brand,
            'nama_produk' => $request->nama_produk,
            'harga'       => $request->harga,
            'stok'        => $request->stok,
            'gambar'      => $gambar,
        ]);

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil diupdate!');
    }

    public function destroy($id) {
        Produk::findOrFail($id)->delete();
        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil dihapus!');
    }
}