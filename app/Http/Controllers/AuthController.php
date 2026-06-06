<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Customer;

class AuthController extends Controller {

    public function loginForm() {
        return view('auth.login');
    }

    public function login(Request $request) {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            Auth::login($user);
             session()->forget('keranjang');
            if ($user->email === 'admin@beautystore.com') {
                return redirect()->route('admin.dashboard');
            }
            return redirect()->route('home');
        }

        return back()->withErrors(['email' => 'Email atau password salah.']);
    }

    public function registerForm() {
        return view('auth.register');
    }

    public function register(Request $request) {
        $request->validate([
            'nama'     => 'required',
            'email'    => 'required|email',
            'password' => 'required|min:6',
            'alamat'   => 'required',
        ]);

        if (User::where('email', $request->email)->exists()) {
            return back()->withErrors(['email' => 'Email sudah terdaftar.']);
        }

        try {
            $idUser     = (User::max('id_user') ?? 0) + 1;
            $idCustomer = (Customer::max('id_customer') ?? 0) + 1;

            User::create([
                'id_user'  => $idUser,
                'nama'     => $request->nama,
                'email'    => $request->email,
                'password' => Hash::make($request->password),
            ]);

            Customer::create([
                'id_customer' => $idCustomer,
                'nama'        => $request->nama,
                'email'       => $request->email,
                'alamat'      => $request->alamat,
            ]);

            $user = User::where('email', $request->email)->first();
            Auth::login($user);

            return redirect()->route('home');

        } catch (\Exception $e) {
            dd('Error: ' . $e->getMessage());
        }
    }

    public function logout(Request $request) {
        Auth::logout();
        return redirect()->route('login');
    }
}