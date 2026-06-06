@extends('layouts.app')

@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-md-5">
        <div class="card p-4">
            <div class="text-center mb-4">
                <h2 style="color:#e91e8c"><i class="fas fa-spa me-2"></i>Beauty Store</h2>
                <p class="text-muted">Masuk ke akun kamu </p>
            </div>
            @if($errors->any())
                <div class="alert alert-danger rounded-pill text-center">{{ $errors->first() }}</div>
            @endif
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-bold" style="color:#c2185b">Email</label>
                    <input type="email" name="email" class="form-control rounded-pill px-4"
                           placeholder="email@kamu.com" value="{{ old('email') }}" required>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-bold" style="color:#c2185b">Password</label>
                    <input type="password" name="password" class="form-control rounded-pill px-4"
                           placeholder="••••••••" required>
                </div>
                <button type="submit" class="btn btn-pink w-100 py-2 fw-bold">
                    <i class="fas fa-sign-in-alt me-2"></i>Login
                </button>
            </form>
            <div class="text-center mt-3">
                <small class="text-muted">Belum punya akun?
                    <a href="{{ route('register') }}" style="color:#e91e8c">Daftar sekarang</a>
                </small>
            </div>
            <div class="text-center mt-2">
    <small class="text-muted">Login sebagai admin?
        <a href="{{ route('admin.login') }}" style="color:#e91e8c">Klik di sini</a>
    </small>
</div>
        </div>
    </div>
</div>
@endsection