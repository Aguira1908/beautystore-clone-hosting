<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Http\Request;

class AdminBrandController extends Controller {

    public function index() {
        $brands = Brand::all();
        return view('admin.brand.index', compact('brands'));
    }

    public function store(Request $request) {
        $request->validate(['nama_brand' => 'required']);
        $id = (Brand::max('id_brand') ?? 0) + 1;
        Brand::create([
            'id_brand'   => $id,
            'nama_brand' => $request->nama_brand,
        ]);
        return redirect()->route('admin.brand.index')->with('success', 'Brand berhasil ditambahkan!');
    }

    public function destroy($id) {
        Brand::findOrFail($id)->delete();
        return redirect()->route('admin.brand.index')->with('success', 'Brand berhasil dihapus!');
    }
}