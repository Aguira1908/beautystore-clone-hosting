@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-9">
        <a href="{{ route('home') }}" class="btn btn-outline-pink btn-sm mb-4">
            <i class="fas fa-arrow-left me-1"></i>Kembali
        </a>
        <div class="card p-4">
            <div class="row g-4 align-items-center">
                <div class="col-md-5 text-center">
                    <div class="p-4 rounded-4" style="background:#fff0f5">
                        <img src="{{ asset('images/' . $produk->gambar) }}"
                             alt="{{ $produk->nama_produk }}"
                             style="max-height:280px; object-fit:contain; width:100%"
                             onerror="this.src='https://via.placeholder.com/280x280/fce4ec/e91e8c?text=🌸'">
                    </div>
                </div>
                <div class="col-md-7">
                    <span class="badge rounded-pill mb-2 px-3 py-2" style="background:#fce4ec; color:#e91e8c">
                        <i class="fas fa-tag me-1"></i>{{ $produk->brand->nama_brand ?? '-' }}
                    </span>
                    <h3 class="fw-bold mt-2">{{ $produk->nama_produk }}</h3>
                    <h4 class="fw-bold my-3" style="color:#e91e8c">
                        Rp {{ number_format($produk->harga, 0, ',', '.') }}
                    </h4>
                    <p class="text-muted">
                        <i class="fas fa-cubes me-2" style="color:#e91e8c"></i>
                        Stok tersedia: <strong>{{ $produk->stok }}</strong>
                    </p>

                    @auth
                    <form method="POST" action="{{ route('keranjang.tambah') }}" class="mt-4">
                        @csrf
                        <input type="hidden" name="id_produk" value="{{ $produk->id_produk }}">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <label class="fw-bold" style="color:#c2185b">Jumlah:</label>
                            <input type="number" name="jumlah" value="1" min="1"
                                   max="{{ $produk->stok }}"
                                   class="form-control rounded-pill text-center"
                                   style="width:100px">
                        </div>
                        <button type="submit" class="btn btn-pink px-5 py-2 fw-bold">
                            <i class="fas fa-shopping-bag me-2"></i>Tambah ke Keranjang
                        </button>
                    </form>
                    @else
                    <div class="alert rounded-pill text-center mt-4" style="background:#fce4ec; color:#c2185b">
                        <a href="{{ route('login') }}" style="color:#e91e8c; font-weight:600">Login</a>
                        untuk menambahkan ke keranjang 🌸
                    </div>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</div>
@endsection