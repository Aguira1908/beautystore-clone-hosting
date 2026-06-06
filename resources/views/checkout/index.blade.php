@extends('layouts.app')

@section('content')
<h4 class="fw-bold mb-4" style="color:#c2185b">
    <i class="fas fa-credit-card me-2"></i>Checkout
</h4>

<div class="row g-4">
    <div class="col-md-7">
        <div class="card p-4 mb-4">
            <h6 class="fw-bold mb-3" style="color:#c2185b">
                <i class="fas fa-map-marker-alt me-2"></i>Informasi Pengiriman
            </h6>
            <div class="p-3 rounded-3" style="background:#fff5f9">
                <p class="mb-1"><strong>{{ $customer->nama }}</strong></p>
                <p class="mb-1 text-muted"><i class="fas fa-envelope me-2"></i>{{ $customer->email }}</p>
                <p class="mb-0 text-muted"><i class="fas fa-map-marker-alt me-2"></i>{{ $customer->alamat }}</p>
            </div>
        </div>
        <div class="card p-4">
            <h6 class="fw-bold mb-3" style="color:#c2185b">
                <i class="fas fa-box me-2"></i>Detail Pesanan
            </h6>
            @foreach($keranjang as $item)
            <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                <div class="d-flex align-items-center gap-3">
                    <img src="{{ asset('images/' . $item['gambar']) }}"
                         style="width:50px; height:50px; object-fit:contain; background:#fce4ec; border-radius:8px; padding:4px"
                         onerror="this.src='https://via.placeholder.com/50x50/fce4ec/e91e8c?text=🌸'">
                    <div>
                        <p class="mb-0 fw-bold small">{{ $item['nama_produk'] }}</p>
                        <small class="text-muted">{{ $item['jumlah'] }} x Rp {{ number_format($item['harga'], 0, ',', '.') }}</small>
                    </div>
                </div>
                <span class="fw-bold" style="color:#e91e8c">
                    Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                </span>
            </div>
            @endforeach
        </div>
    </div>

    <div class="col-md-5">
        <div class="card p-4">
            <h6 class="fw-bold mb-3" style="color:#c2185b">
                <i class="fas fa-receipt me-2"></i>Total Pembayaran
            </h6>
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted">Subtotal</span>
                <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted">Ongkir</span>
                <span class="text-success fw-bold">GRATIS 🎉</span>
            </div>
            <hr>
            <div class="d-flex justify-content-between mb-4">
                <span class="fw-bold">Total</span>
                <span class="fw-bold fs-5" style="color:#e91e8c">
                    Rp {{ number_format($total, 0, ',', '.') }}
                </span>
            </div>
            <form method="POST" action="{{ route('checkout.proses') }}">
                @csrf
                <button type="submit" class="btn btn-pink w-100 py-2 fw-bold"
                        onclick="return confirm('Konfirmasi pesanan?')">
                    <i class="fas fa-check-circle me-2"></i>Konfirmasi Pesanan
                </button>
            </form>
            <a href="{{ route('keranjang.index') }}" class="btn btn-outline-pink w-100 mt-2">
                <i class="fas fa-arrow-left me-2"></i>Kembali ke Keranjang
            </a>
        </div>
    </div>
</div>
@endsection