<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;

class KeranjangController extends Controller {

    public function index() {
        $keranjang = session()->get('keranjang', []);
        $total = array_sum(array_column($keranjang, 'subtotal'));
        return view('keranjang.index', compact('keranjang', 'total'));
    }

    public function tambah(Request $request) {
        $produk = Produk::findOrFail($request->id_produk);
        $keranjang = session()->get('keranjang', []);

        if (isset($keranjang[$produk->id_produk])) {
            $keranjang[$produk->id_produk]['jumlah'] += $request->jumlah;
            $keranjang[$produk->id_produk]['subtotal'] = $keranjang[$produk->id_produk]['jumlah'] * $produk->harga;
        } else {
            $keranjang[$produk->id_produk] = [
                'id_produk'   => $produk->id_produk,
                'nama_produk' => $produk->nama_produk,
                'harga'       => $produk->harga,
                'gambar'      => $produk->gambar,
                'jumlah'      => $request->jumlah,
                'subtotal'    => $produk->harga * $request->jumlah,
            ];
        }

        session()->put('keranjang', $keranjang);
        return redirect()->route('keranjang.index')->with('success', 'Produk ditambahkan ke keranjang!');
    }

    public function hapus($id) {
        $keranjang = session()->get('keranjang', []);
        unset($keranjang[$id]);
        session()->put('keranjang', $keranjang);
        return redirect()->route('keranjang.index')->with('success', 'Produk dihapus dari keranjang.');
    }
}