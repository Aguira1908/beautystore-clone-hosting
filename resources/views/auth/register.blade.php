@extends('layouts.app')

@section('content')
<div class="row justify-content-center mt-4">
    <div class="col-md-6">
        <div class="card p-4">
            <div class="text-center mb-4">
                <h2 style="color:#e91e8c"><i class="fas fa-spa me-2"></i>Daftar Akun</h2>
                <p class="text-muted">Bergabung dengan Beauty Store 🌸</p>
            </div>
            @if($errors->any())
                <div class="alert alert-danger rounded-pill text-center">{{ $errors->first() }}</div>
            @endif
            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-bold" style="color:#c2185b">Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control rounded-pill px-4"
                           placeholder="Nama kamu" value="{{ old('nama') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold" style="color:#c2185b">Email</label>
                    <input type="email" name="email" class="form-control rounded-pill px-4"
                           placeholder="email@kamu.com" value="{{ old('email') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold" style="color:#c2185b">Password</label>
                    <input type="password" name="password" class="form-control rounded-pill px-4"
                           placeholder="Minimal 6 karakter" required>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-bold" style="color:#c2185b">Alamat</label>
                    <textarea name="alamat" class="form-control rounded-3 px-4" rows="3"
                              placeholder="Alamat lengkap kamu" required>{{ old('alamat') }}</textarea>
                </div>
                <button type="submit" class="btn btn-pink w-100 py-2 fw-bold">
                    <i class="fas fa-user-plus me-2"></i>Daftar Sekarang
                </button>
            </form>
            <div class="text-center mt-3">
                <small class="text-muted">Sudah punya akun?
                    <a href="{{ route('login') }}" style="color:#e91e8c">Login di sini</a>
                </small>
            </div>
        </div>
    </div>
</div>
@endsection