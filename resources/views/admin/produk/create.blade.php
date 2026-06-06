@extends('layouts.admin')

@section('content')
<div class="d-flex align-items-center mb-4">
    <a href="{{ route('admin.produk.index') }}" class="btn btn-outline-pink btn-sm me-3">
        <i class="fas fa-arrow-left"></i>
    </a>
    <h4 class="fw-bold mb-0" style="color:#c2185b">Tambah Produk</h4>
</div>

<div class="card p-4" style="max-width:600px">
    <form method="POST" action="{{ route('admin.produk.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label class="form-label fw-bold" style="color:#c2185b">Nama Produk</label>
            <input type="text" name="nama_produk" class="form-control rounded-pill px-4"
                   placeholder="Nama produk" required>
        </div>
        <div class="mb-3">
            <label class="form-label fw-bold" style="color:#c2185b">Brand</label>
            <select name="id_brand" class="form-select rounded-pill px-4" required>
                <option value="">Pilih Brand</option>
                @foreach($brands as $brand)
                    <option value="{{ $brand->id_brand }}">{{ $brand->nama_brand }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label fw-bold" style="color:#c2185b">Harga</label>
            <input type="number" name="harga" class="form-control rounded-pill px-4"
                   placeholder="Contoh: 150000" required>
        </div>
        <div class="mb-3">
            <label class="form-label fw-bold" style="color:#c2185b">Stok</label>
            <input type="number" name="stok" class="form-control rounded-pill px-4"
                   placeholder="Jumlah stok" required>
        </div>
        <div class="mb-4">
            <label class="form-label fw-bold" style="color:#c2185b">Gambar Produk</label>
            <input type="file" name="gambar" class="form-control rounded-3" accept="image/*">
        </div>
        <button type="submit" class="btn btn-pink px-5 py-2 fw-bold">
            <i class="fas fa-save me-2"></i>Simpan Produk
        </button>
    </form>
</div>
@endsection