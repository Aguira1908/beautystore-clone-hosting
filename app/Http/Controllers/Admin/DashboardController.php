<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\Customer;

class DashboardController extends Controller {
    public function index() {
        $totalProduk     = Produk::count();
        $totalTransaksi  = Transaksi::count();
        $totalCustomer   = Customer::count();
        $totalPendapatan = Transaksi::sum('total');
        $transaksiTerbaru = Transaksi::with('customer')
                            ->orderBy('id_transaksi', 'desc')
                            ->take(5)->get();

        return view('admin.dashboard', compact(
            'totalProduk', 'totalTransaksi', 'totalCustomer', 
            'totalPendapatan', 'transaksiTerbaru'
        ));
    }
}