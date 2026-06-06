@extends('layouts.admin')

@section('content')
<h4 class="fw-bold mb-4" style="color:#c2185b">
    <i class="fas fa-chart-pie me-2"></i>Dashboard
</h4>

<div class="row g-4 mb-5">
    <div class="col-md-3">
        <div class="stat-card" style="background:linear-gradient(135deg,#e91e8c,#c2185b)">
            <i class="fas fa-box fa-2x mb-2 opacity-75"></i>
            <h3 class="fw-bold">{{ $totalProduk }}</h3>
            <p class="mb-0 opacity-75">Total Produk</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background:linear-gradient(135deg,#9c27b0,#7b1fa2)">
            <i class="fas fa-receipt fa-2x mb-2 opacity-75"></i>
            <h3 class="fw-bold">{{ $totalTransaksi }}</h3>
            <p class="mb-0 opacity-75">Total Transaksi</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background:linear-gradient(135deg,#f06292,#e91e8c)">
            <i class="fas fa-users fa-2x mb-2 opacity-75"></i>
            <h3 class="fw-bold">{{ $totalCustomer }}</h3>
            <p class="mb-0 opacity-75">Total Customer</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background:linear-gradient(135deg,#ff7043,#f4511e)">
            <i class="fas fa-wallet fa-2x mb-2 opacity-75"></i>
            <h6 class="fw-bold">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h6>
            <p class="mb-0 opacity-75">Total Pendapatan</p>
        </div>
    </div>
</div>

<div class="card p-4">
    <h6 class="fw-bold mb-3" style="color:#c2185b">
        <i class="fas fa-clock me-2"></i>Transaksi Terbaru
    </h6>
    <div class="table-responsive">
        <table class="table table-hover rounded-3 overflow-hidden">
            <thead>
                <tr>
                    <th>No. Transaksi</th>
                    <th>Customer</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transaksiTerbaru as $t)
                <tr>
                    <td>#{{ str_pad($t->id_transaksi, 5, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ $t->customer->nama ?? '-' }}</td>
                    <td>{{ \Carbon\Carbon::parse($t->tanggal)->format('d M Y') }}</td>
                    <td style="color:#e91e8c">Rp {{ number_format($t->total, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection