@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <h4 class="fw-bold mb-4" style="color:#c2185b">
            <i class="fas fa-user me-2"></i>Profil Saya
        </h4>
        <div class="card p-4">
            <div class="text-center mb-4">
                <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                     style="width:80px; height:80px; background:linear-gradient(135deg,#e91e8c,#c2185b)">
                    <i class="fas fa-user fa-2x text-white"></i>
                </div>
                <h5 class="fw-bold">{{ $customer->nama }}</h5>
                <small class="text-muted">{{ $customer->email }}</small>
            </div>

            @if(session('success'))
                <div class="alert rounded-pill text-center mb-3" style="background:#fce4ec; color:#c2185b">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('customer.profil.update') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-bold" style="color:#c2185b">Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control rounded-pill px-4"
                           value="{{ $customer->nama }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold" style="color:#c2185b">Email</label>
                    <input type="email" class="form-control rounded-pill px-4"
                           value="{{ $customer->email }}" disabled>
                    <small class="text-muted ps-2">Email tidak bisa diubah</small>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold" style="color:#c2185b">Alamat</label>
                    <textarea name="alamat" class="form-control rounded-3 px-4" rows="3" required>{{ $customer->alamat }}</textarea>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-bold" style="color:#c2185b">
                        Password Baru
                        <small class="text-muted fw-normal">(kosongkan jika tidak ingin ubah)</small>
                    </label>
                    <input type="password" name="password" class="form-control rounded-pill px-4"
                           placeholder="Minimal 6 karakter">
                </div>
                <button type="submit" class="btn btn-pink w-100 py-2 fw-bold">
                    <i class="fas fa-save me-2"></i>Simpan Perubahan
                </button>
            </form>
        </div>
    </div>
</div>
@endsection