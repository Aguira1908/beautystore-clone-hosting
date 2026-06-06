@extends('layouts.admin')

@section('content')
<div class="d-flex align-items-center mb-4">
    <a href="{{ route('admin.transaksi') }}" class="btn btn-outline-pink btn-sm me-3">
        <i class="fas fa-arrow-left"></i>
    </a>
    <h4 class="fw-bold mb-0" style="color:#c2185b">
        Detail Transaksi #{{ str_pad($transaksi->id_transaksi, 5, '0', STR_PAD_LEFT) }}
    </h4>
</div>

<div class="row g-4">
    <div class="col-md-5">
        <div class="card p-4">
            <h6 class="fw-bold mb-3" style="color:#c2185b">
                <i class="fas fa-user me-2"></i>Info Customer
            </h6>
            <p class="mb-1"><strong>{{ $transaksi->customer->nama ?? '-' }}</strong></p>
            <p class="mb-1 text-muted">{{ $transaksi->customer->email ?? '-' }}</p>
            <p class="mb-0 text-muted">{{ $transaksi->customer->alamat ?? '-' }}</p>
            <hr>
            <p class="mb-1"><small class="text-muted">Tanggal:</small></p>
            <p class="fw-bold">{{ \Carbon\Carbon::parse($transaksi->tanggal)->format('d M Y, H:i') }}</p>
        </div>
    </div>
    <div class="col-md-7">
        <div class="card p-4">
            <h6 class="fw-bold mb-3" style="color:#c2185b">
                <i class="fas fa-box me-2"></i>Produk Dibeli
            </h6>
            @foreach($transaksi->details as $detail)
            <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                <div class="d-flex align-items-center gap-3">
                    <img src="{{ asset('images/' . $detail->produk->gambar) }}"
                         style="width:45px; height:45px; object-fit:contain; background:#fce4ec; border-radius:8px; padding:4px"
                         onerror="this.src='https://via.placeholder.com/45/fce4ec/e91e8c?text=🌸'">
                    <div>
                        <p class="mb-0 fw-bold small">{{ $detail->produk->nama_produk }}</p>
                        <small class="text-muted">{{ $detail->jumlah }} pcs</small>
                    </div>
                </div>
                <span style="color:#e91e8c">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</span>
            </div>
            @endforeach
            <div class="d-flex justify-content-between mt-3 pt-2">
                <span class="fw-bold">Total</span>
                <span class="fw-bold fs-5" style="color:#e91e8c">
                    Rp {{ number_format($transaksi->total, 0, ',', '.') }}
                </span>
            </div>
        </div>
    </div>
</div>
@endsection