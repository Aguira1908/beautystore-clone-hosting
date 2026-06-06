@extends('layouts.admin')

@section('content')
<h4 class="fw-bold mb-4" style="color:#c2185b">
    <i class="fas fa-receipt me-2"></i>Semua Transaksi
</h4>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>No. Transaksi</th>
                    <th>Customer</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transaksis as $t)
                <tr>
                    <td class="fw-bold">#{{ str_pad($t->id_transaksi, 5, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ $t->customer->nama ?? '-' }}</td>
                    <td>{{ \Carbon\Carbon::parse($t->tanggal)->format('d M Y') }}</td>
                    <td style="color:#e91e8c">Rp {{ number_format($t->total, 0, ',', '.') }}</td>
                    <td>
                        <a href="{{ route('admin.transaksi.show', $t->id_transaksi) }}"
                           class="btn btn-sm btn-pink rounded-pill px-3">
                            <i class="fas fa-eye me-1"></i>Detail
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection