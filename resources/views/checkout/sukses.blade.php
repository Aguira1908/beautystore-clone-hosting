@extends('layouts.app')

@section('content')
<div class="row justify-content-center mt-4">
    <div class="col-md-7">
        <div class="card p-5 text-center">
            <div class="mb-4">
                <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                     style="width:90px; height:90px; background:linear-gradient(135deg,#e91e8c,#c2185b)">
                    <i class="fas fa-check fa-2x text-white"></i>
                </div>
                <h3 class="fw-bold" style="color:#c2185b">Pesanan Berhasil! 🎉</h3>
                <p class="text-muted">Terima kasih telah berbelanja di Beauty Store 🌸</p>
            </div>

            <div class="p-3 rounded-3 text-start mb-4" style="background:#fff5f9">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">No. Transaksi</span>
                    <span class="fw-bold">#{{ str_pad($transaksi->id_transaksi, 5, '0', STR_PAD_LEFT) }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Tanggal</span>
                    <span>{{ \Carbon\Carbon::parse($transaksi->tanggal)->format('d M Y') }}</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-muted">Total</span>
                    <span class="fw-bold" style="color:#e91e8c">
                        Rp {{ number_format($transaksi->total, 0, ',', '.') }}
                    </span>
                </div>
            </div>

            <h6 class="fw-bold text-start mb-3" style="color:#c2185b">Detail Produk:</h6>
            @foreach($transaksi->details as $detail)
            <div class="d-flex justify-content-between align-items-center py-2 border-bottom text-start">
                <div>
                    <p class="mb-0 fw-bold small">{{ $detail->produk->nama_produk }}</p>
                    <small class="text-muted">{{ $detail->jumlah }} pcs</small>
                </div>
                <span style="color:#e91e8c">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</span>
            </div>
            @endforeach

            <a href="{{ route('home') }}" class="btn btn-pink mt-4 px-5 py-2 fw-bold">
                <i class="fas fa-store me-2"></i>Belanja Lagi
            </a>
        </div>
    </div>
</div>
@endsection