@extends('layouts.admin')

@section('content')
<div class="d-flex align-items-center mb-4">
    <a href="{{ route('admin.produk.index') }}" class="btn btn-outline-pink btn-sm me-3">
        <i class="fas fa-arrow-left"></i>
    </a>
    <h4 class="fw-bold mb-0" style="color:#c2185b">Edit Produk</h4>
</div>

<div class="card p-4" style="max-width:600px">
    <form method="POST" action="{{ route('admin.produk.update', $produk->id_produk) }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="mb-3">
            <label class="form-label fw-bold" style="color:#c2185b">Nama Produk</label>
            <input type="text" name="nama_produk" class="form-control rounded-pill px-4"
                   value="{{ $produk->nama_produk }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label fw-bold" style="color:#c2185b">Brand</label>
            <select name="id_brand" class="form-select rounded-pill px-4" required>
                @foreach($brands as $brand)
                    <option value="{{ $brand->id_brand }}"
                        {{ $produk->id_brand == $brand->id_brand ? 'selected' : '' }}>
                        {{ $brand->nama_brand }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label fw-bold" style="color:#c2185b">Harga</label>
            <input type="number" name="harga" class="form-control rounded-pill px-4"
                   value="{{ $produk->harga }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label fw-bold" style="color:#c2185b">Stok</label>
            <input type="number" name="stok" class="form-control rounded-pill px-4"
                   value="{{ $produk->stok }}" required>
        </div>
        <div class="mb-2">
            <label class="form-label fw-bold" style="color:#c2185b">Gambar Sekarang</label>
            <div class="p-2 rounded-3 text-center mb-2" style="background:#fff5f9; width:fit-content">
                <img src="{{ asset('images/' . $produk->gambar) }}"
                     style="height:80px; object-fit:contain"
                     onerror="this.src='https://via.placeholder.com/80/fce4ec/e91e8c?text=🌸'">
            </div>
        </div>
        <div class="mb-4">
            <label class="form-label fw-bold" style="color:#c2185b">Ganti Gambar (opsional)</label>
            <input type="file" name="gambar" class="form-control rounded-3" accept="image/*">
        </div>
        <button type="submit" class="btn btn-pink px-5 py-2 fw-bold">
            <i class="fas fa-save me-2"></i>Update Produk
        </button>
    </form>
</div>
@endsection