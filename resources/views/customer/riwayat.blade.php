@extends('layouts.app')

@section('content')
<h4 class="fw-bold mb-4" style="color:#c2185b">
    <i class="fas fa-history me-2"></i>Riwayat Pesanan
</h4>

@if($transaksis->isEmpty())
    <div class="text-center py-5">
        <i class="fas fa-box-open fa-4x mb-3" style="color:#f48fb1"></i>
        <h5 class="text-muted">Belum ada pesanan 😢</h5>
        <a href="{{ route('home') }}" class="btn btn-pink mt-3 px-5">
            <i class="fas fa-store me-2"></i>Mulai Belanja
        </a>
    </div>
@else
    @foreach($transaksis as $transaksi)
    <div class="card mb-4 p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h6 class="fw-bold mb-0" style="color:#c2185b">
                    #{{ str_pad($transaksi->id_transaksi, 5, '0', STR_PAD_LEFT) }}
                </h6>
                <small class="text-muted">
                    {{ \Carbon\Carbon::parse($transaksi->tanggal)->format('d M Y, H:i') }}
                </small>
            </div>
            <span class="badge rounded-pill px-3 py-2" style="background:#fce4ec; color:#e91e8c; font-size:14px">
                Rp {{ number_format($transaksi->total, 0, ',', '.') }}
            </span>
        </div>
        <hr>
        @foreach($transaksi->details as $detail)
        <div class="d-flex align-items-center gap-3 py-2">
            <img src="{{ asset('images/' . $detail->produk->gambar) }}"
                 style="width:55px; height:55px; object-fit:contain; background:#fce4ec; border-radius:10px; padding:5px"
                 onerror="this.src='https://via.placeholder.com/55x55/fce4ec/e91e8c?text=🌸'">
            <div class="flex-grow-1">
                <p class="mb-0 fw-bold small">{{ $detail->produk->nama_produk }}</p>
                <small class="text-muted">{{ $detail->jumlah }} pcs</small>
            </div>
            <span style="color:#e91e8c" class="fw-bold">
                Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
            </span>
        </div>
        @endforeach
    </div>
    @endforeach
@endif
@endsection