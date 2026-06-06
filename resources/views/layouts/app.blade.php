<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beauty Store 🌸</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --pink-primary: #e91e8c;
            --pink-light: #fce4ec;
            --pink-medium: #f48fb1;
            --pink-dark: #c2185b;
        }
        body { background-color: #fff5f9; font-family: 'Segoe UI', sans-serif; }
        .navbar { background: linear-gradient(135deg, #e91e8c, #c2185b) !important; }
        .navbar-brand, .nav-link { color: white !important; font-weight: 600; }
        .nav-link:hover { color: #fce4ec !important; }
        .btn-pink { background: linear-gradient(135deg, #e91e8c, #c2185b); color: white; border: none; border-radius: 25px; padding: 8px 24px; }
        .btn-pink:hover { background: linear-gradient(135deg, #c2185b, #880e4f); color: white; }
        .btn-outline-pink { border: 2px solid #e91e8c; color: #e91e8c; border-radius: 25px; padding: 8px 24px; background: transparent; }
        .btn-outline-pink:hover { background: #e91e8c; color: white; }
        .card { border: none; border-radius: 15px; box-shadow: 0 4px 15px rgba(233,30,140,0.1); }
        .card:hover { transform: translateY(-5px); transition: 0.3s; box-shadow: 0 8px 25px rgba(233,30,140,0.2); }
        .badge-pink { background: #e91e8c; color: white; border-radius: 50%; padding: 3px 7px; font-size: 11px; }
        footer { background: linear-gradient(135deg, #e91e8c, #c2185b); color: white; margin-top: 60px; padding: 30px 0; }
        .alert-success { background: #fce4ec; border-color: #f48fb1; color: #c2185b; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            <i class="fas fa-spa me-2"></i>Beauty Store 🌸
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}"><i class="fas fa-home me-1"></i>Beranda</a>
                </li>
                @auth
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('keranjang.index') }}">
                        <i class="fas fa-shopping-bag me-1"></i>Keranjang
                        @if(session('keranjang'))
                            <span class="badge-pink">{{ count(session('keranjang')) }}</span>
                        @endif
                    </a>
                </li>
                <li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
        <i class="fas fa-user me-1"></i>{{ Auth::user()->nama }}
    </a>
    <ul class="dropdown-menu">
        @if(Auth::user()->email === 'admin@beautystore.com')
        <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">
            <i class="fas fa-cog me-2"></i>Admin Panel</a>
        </li>
        @else
        <li><a class="dropdown-item" href="{{ route('customer.profil') }}">
            <i class="fas fa-user me-2"></i>Profil Saya</a>
        </li>
        <li><a class="dropdown-item" href="{{ route('customer.riwayat') }}">
            <i class="fas fa-history me-2"></i>Riwayat Pesanan</a>
        </li>
        @endif
        <li><hr class="dropdown-divider"></li>
        <li>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="dropdown-item">
                    <i class="fas fa-sign-out-alt me-2"></i>Logout
                </button>
            </form>
        </li>
    </ul>
</li>
                @else
<li class="nav-item">
    <a class="nav-link" href="{{ route('login') }}">
        <i class="fas fa-sign-in-alt me-1"></i>Login
    </a>
</li>
<li class="nav-item ms-2">
    <a class="btn btn-outline-light btn-sm rounded-pill" href="{{ route('register') }}">Daftar</a>
</li>
@endauth
                
            </ul>
        </div>
    </div>
</nav>

<div class="container my-4">
    @if(session('success'))
        <div class="alert alert-success rounded-pill text-center">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        </div>
    @endif
    @yield('content')
</div>

<footer class="text-center">
    <p class="mb-0"><i class="fas fa-spa me-2"></i>Beauty Store © 2026 — Cantik itu Hak Semua Orang 🌸</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>