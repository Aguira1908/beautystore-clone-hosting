<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\Customer;
use App\Models\Produk;

class TransaksiController extends Controller {

    public function checkoutForm() {
        $keranjang = session()->get('keranjang', []);
        if (empty($keranjang)) {
            return redirect()->route('keranjang.index');
        }
        $total    = array_sum(array_column($keranjang, 'subtotal'));
        $customer = Customer::where('email', Auth::user()->email)->first();

        return view('checkout.index', compact('keranjang', 'total', 'customer'));
    }

    public function checkout(Request $request) {
        $keranjang = session()->get('keranjang', []);
        if (empty($keranjang)) {
            return redirect()->route('home');
        }

        $user     = Auth::user();
        $customer = Customer::where('email', $user->email)->first();
        $total    = array_sum(array_column($keranjang, 'subtotal'));

        $idTransaksi = (Transaksi::max('id_transaksi') ?? 0) + 1;

        Transaksi::create([
            'id_transaksi' => $idTransaksi,
            'tanggal'      => now(),
            'id_user'      => $user->id_user,
            'id_customer'  => $customer->id_customer,
            'total'        => $total,
        ]);

        $idDetail = (DetailTransaksi::max('id_detail') ?? 0) + 1;
        foreach ($keranjang as $item) {
            DetailTransaksi::create([
                'id_detail'    => $idDetail++,
                'id_transaksi' => $idTransaksi,
                'id_produk'    => $item['id_produk'],
                'jumlah'       => $item['jumlah'],
                'subtotal'     => $item['subtotal'],
            ]);

            Produk::where('id_produk', $item['id_produk'])
                ->decrement('stok', $item['jumlah']);
        }

        session()->forget('keranjang');
        return redirect()->route('checkout.sukses', $idTransaksi);
    }

    public function sukses($id) {
        $transaksi = Transaksi::with(['details.produk', 'customer'])->findOrFail($id);
        return view('checkout.sukses', compact('transaksi'));
    }
}