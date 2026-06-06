@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0" style="color:#c2185b">
        <i class="fas fa-box me-2"></i>Kelola Produk
    </h4>
    <a href="{{ route('admin.produk.create') }}" class="btn btn-pink px-4">
        <i class="fas fa-plus me-2"></i>Tambah Produk
    </a>
</div>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Gambar</th>
                    <th>Nama Produk</th>
                    <th>Brand</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($produks as $produk)
                <tr>
                    <td>
                        <img src="{{ asset('images/' . $produk->gambar) }}"
                             style="width:50px; height:50px; object-fit:contain; background:#fce4ec; border-radius:8px; padding:4px"
                             onerror="this.src='https://via.placeholder.com/50/fce4ec/e91e8c?text=🌸'">
                    </td>
                    <td class="fw-bold">{{ $produk->nama_produk }}</td>
                    <td>
                        <span class="badge rounded-pill" style="background:#fce4ec; color:#e91e8c">
                            {{ $produk->brand->nama_brand ?? '-' }}
                        </span>
                    </td>
                    <td style="color:#e91e8c">Rp {{ number_format($produk->harga, 0, ',', '.') }}</td>
                    <td>{{ $produk->stok }}</td>
                    <td>
                        <a href="{{ route('admin.produk.edit', $produk->id_produk) }}"
                           class="btn btn-sm btn-outline-warning rounded-pill me-1">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form method="POST" action="{{ route('admin.produk.destroy', $produk->id_produk) }}"
                              class="d-inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill"
                                    onclick="return confirm('Hapus produk ini?')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection