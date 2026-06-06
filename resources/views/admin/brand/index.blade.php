@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0" style="color:#c2185b">
        <i class="fas fa-tags me-2"></i>Kelola Brand
    </h4>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card p-4">
            <h6 class="fw-bold mb-3" style="color:#c2185b">Tambah Brand Baru</h6>
            <form method="POST" action="{{ route('admin.brand.store') }}">
                @csrf
                <div class="mb-3">
                    <input type="text" name="nama_brand" class="form-control rounded-pill px-4"
                           placeholder="Nama brand baru" required>
                </div>
                <button type="submit" class="btn btn-pink w-100">
                    <i class="fas fa-plus me-2"></i>Tambah Brand
                </button>
            </form>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card p-4">
            <h6 class="fw-bold mb-3" style="color:#c2185b">Daftar Brand</h6>
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Brand</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($brands as $brand)
                    <tr>
                        <td>{{ $brand->id_brand }}</td>
                        <td class="fw-bold">{{ $brand->nama_brand }}</td>
                        <td>
                            <form method="POST" action="{{ route('admin.brand.destroy', $brand->id_brand) }}" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill"
                                        onclick="return confirm('Hapus brand ini?')">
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
</div>
@endsection