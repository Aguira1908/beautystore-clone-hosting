@extends('layouts.app')

@section('content')
{{-- Hero Banner --}}
<div class="rounded-4 p-5 mb-5 text-white text-center"
     style="background: linear-gradient(135deg, #e91e8c, #c2185b);">
    <h1 class="fw-bold display-5">🌸 Beauty Store</h1>
    <p class="lead mb-4">Temukan produk skincare terbaik untukmu</p>
    <form method="GET" action="{{ route('home') }}" class="d-flex justify-content-center">
        <input type="text" name="search" class="form-control rounded-pill px-4"
               style="max-width:400px" placeholder="Cari produk..." value="{{ request('search') }}">
        <button type="submit" class="btn btn-light rounded-pill px-4 ms-2"
                style="color:#e91e8c; font-weight:600">Cari</button>
    </form>
</div>

{{-- Produk Grid --}}
<h5 class="fw-bold mb-4" style="color:#c2185b">
    <i class="fas fa-box-open me-2"></i>Semua Produk
    <span class="badge rounded-pill ms-2" style="background:#e91e8c">{{ $produks->count() }}</span>
</h5>

@if($produks->isEmpty())
    <div class="text-center py-5">
        <i class="fas fa-box-open fa-3x mb-3" style="color:#f48fb1"></i>
        <p class="text-muted">Produk tidak ditemukan 😢</p>
    </div>
@else
<div class="row row-cols-1 row-cols-md-3 row-cols-lg-4 g-4">
    @foreach($produks as $produk)
    <div class="col">
        <div class="card h-100">
            <div class="text-center p-3" style="background:#fff0f5; border-radius:15px 15px 0 0">
                <img src="{{ asset('images/' . $produk->gambar) }}"
                     alt="{{ $produk->nama_produk }}"
                     style="height:160px; object-fit:contain"
                     onerror="this.src='https://via.placeholder.com/160x160/fce4ec/e91e8c?text=🌸'">
            </div>
            <div class="card-body d-flex flex-column">
                <span class="badge rounded-pill mb-2"
                      style="background:#fce4ec; color:#e91e8c; width:fit-content">
                    {{ $produk->brand->nama_brand ?? '-' }}
                </span>
                <h6 class="card-title fw-bold">{{ $produk->nama_produk }}</h6>
                <p class="fw-bold fs-5 mt-auto mb-1" style="color:#e91e8c">
                    Rp {{ number_format($produk->harga, 0, ',', '.') }}
                </p>
                <small class="text-muted mb-3">Stok: {{ $produk->stok }}</small>
                <a href="{{ route('produk.show', $produk->id_produk) }}"
                   class="btn btn-pink btn-sm w-100">
                    <i class="fas fa-eye me-1"></i>Lihat Detail
                </a>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endif
@endsection