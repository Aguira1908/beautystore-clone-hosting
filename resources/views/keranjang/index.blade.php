@extends('layouts.app')

@section('content')
<h4 class="fw-bold mb-4" style="color:#c2185b">
    <i class="fas fa-shopping-bag me-2"></i>Keranjang Belanja
</h4>

@if(empty($keranjang))
    <div class="text-center py-5">
        <i class="fas fa-shopping-bag fa-4x mb-3" style="color:#f48fb1"></i>
        <h5 class="text-muted">Keranjang kamu masih kosong 😢</h5>
        <a href="{{ route('home') }}" class="btn btn-pink mt-3 px-5">
            <i class="fas fa-store me-2"></i>Mulai Belanja
        </a>
    </div>
@else
<div class="row g-4">
    <div class="col-md-8">
        <div class="card p-3">
            @foreach($keranjang as $item)
            <div class="d-flex align-items-center gap-3 p-3 mb-2 rounded-3" style="background:#fff5f9">
                <img src="{{ asset('images/' . $item['gambar']) }}"
                     style="width:70px; height:70px; object-fit:contain; background:#fce4ec; border-radius:10px; padding:5px"
                     onerror="this.src='https://via.placeholder.com/70x70/fce4ec/e91e8c?text=🌸'">
                <div class="flex-grow-1">
                    <h6 class="fw-bold mb-1">{{ $item['nama_produk'] }}</h6>
                    <small style="color:#e91e8c">Rp {{ number_format($item['harga'], 0, ',', '.') }}</small>
                </div>
                <div class="text-center">
                    <small class="text-muted d-block">Jumlah</small>
                    <span class="fw-bold fs-5">{{ $item['jumlah'] }}</span>
                </div>
                <div class="text-end">
                    <small class="text-muted d-block">Subtotal</small>
                    <span class="fw-bold" style="color:#e91e8c">
                        Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                    </span>
                </div>
                <form method="POST" action="{{ route('keranjang.hapus', $item['id_produk']) }}">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill"
                            onclick="return confirm('Hapus produk ini?')">
                        <i class="fas fa-trash"></i>
                    </button>
                </form>
            </div>
            @endforeach
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-4">
            <h5 class="fw-bold mb-3" style="color:#c2185b">
                <i class="fas fa-receipt me-2"></i>Ringkasan
            </h5>
            <hr>
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted">Total Item</span>
                <span class="fw-bold">{{ count($keranjang) }}</span>
            </div>
            <div class="d-flex justify-content-between mb-3">
                <span class="text-muted">Total Harga</span>
                <span class="fw-bold fs-5" style="color:#e91e8c">
                    Rp {{ number_format($total, 0, ',', '.') }}
                </span>
            </div>
            <hr>
            <a href="{{ route('checkout.form') }}" class="btn btn-pink w-100 py-2 fw-bold">
                <i class="fas fa-credit-card me-2"></i>Checkout Sekarang
            </a>
            <a href="{{ route('home') }}" class="btn btn-outline-pink w-100 mt-2">
                <i class="fas fa-plus me-2"></i>Tambah Produk
            </a>
        </div>
    </div>
</div>
@endif
@endsection