<?php
namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Brand;
use Illuminate\Http\Request;

class ProdukController extends Controller {

    public function index(Request $request) {
        $query = Produk::with('brand');

        if ($request->brand) {
            $query->where('id_brand', $request->brand);
        }
        if ($request->search) {
            $query->where('nama_produk', 'like', '%' . $request->search . '%');
        }

        $produks = $query->get();
        $brands  = Brand::all();

        return view('produk.index', compact('produks', 'brands'));
    }

    public function show($id) {
        $produk = Produk::with('brand')->findOrFail($id);
        return view('produk.show', compact('produk'));
    }
}