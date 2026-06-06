<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;

class AdminTransaksiController extends Controller {

    public function index() {
        $transaksis = Transaksi::with('customer')->orderBy('id_transaksi', 'desc')->get();
        return view('admin.transaksi.index', compact('transaksis'));
    }

    public function show($id) {
        $transaksi = Transaksi::with(['details.produk', 'customer'])->findOrFail($id);
        return view('admin.transaksi.show', compact('transaksi'));
    }
}