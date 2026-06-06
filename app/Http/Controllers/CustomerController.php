<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Customer;
use App\Models\User;
use App\Models\Transaksi;

class CustomerController extends Controller {

    public function profil() {
        $customer = Customer::where('email', Auth::user()->email)->first();
        return view('customer.profil', compact('customer'));
    }

    public function updateProfil(Request $request) {
        $request->validate([
            'nama'   => 'required',
            'alamat' => 'required',
        ]);

        $customer = Customer::where('email', Auth::user()->email)->first();
        $customer->update([
            'nama'   => $request->nama,
            'alamat' => $request->alamat,
        ]);

        $user = User::find(Auth::user()->id_user);
        $user->update(['nama' => $request->nama]);

        if ($request->password) {
            $user->update(['password' => Hash::make($request->password)]);
        }

        return back()->with('success', 'Profil berhasil diupdate! 🌸');
    }

    public function riwayat() {
        $customer   = Customer::where('email', Auth::user()->email)->first();
        $transaksis = Transaksi::with('details.produk')
                        ->where('id_customer', $customer->id_customer)
                        ->orderBy('id_transaksi', 'desc')
                        ->get();
        return view('customer.riwayat', compact('transaksis'));
    }
}