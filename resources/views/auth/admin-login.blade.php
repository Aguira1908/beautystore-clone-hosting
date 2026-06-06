<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — Beauty Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #fff0f5; font-family: 'Segoe UI', sans-serif; }
        .card { border: none; border-radius: 20px; box-shadow: 0 8px 30px rgba(233,30,140,0.15); }
        .btn-pink { background: linear-gradient(135deg, #e91e8c, #c2185b); color: white; border: none; border-radius: 25px; }
        .btn-pink:hover { background: linear-gradient(135deg, #c2185b, #880e4f); color: white; }
        .form-control { border-radius: 25px; padding: 10px 20px; border: 1px solid #f48fb1; }
        .form-control:focus { border-color: #e91e8c; box-shadow: 0 0 0 0.2rem rgba(233,30,140,0.2); }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center align-items-center" style="min-height:100vh">
        <div class="col-md-4">
            <div class="card p-5">
                <div class="text-center mb-4">
                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                         style="width:70px; height:70px; background:linear-gradient(135deg,#e91e8c,#c2185b)">
                        <i class="fas fa-user-shield fa-2x text-white"></i>
                    </div>
                    <h4 class="fw-bold" style="color:#c2185b">Admin Login</h4>
                    <p class="text-muted small">Beauty Store Admin Panel 🌸</p>
                </div>

                @if($errors->any())
                    <div class="alert text-center rounded-pill mb-3"
                         style="background:#fce4ec; color:#c2185b; border:none">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.login') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold" style="color:#c2185b">Email Admin</label>
                        <input type="email" name="email" class="form-control"
                               placeholder="admin@beautystore.com"
                               value="{{ old('email') }}" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold" style="color:#c2185b">Password</label>
                        <input type="password" name="password" class="form-control"
                               placeholder="••••••••" required>
                    </div>
                    <button type="submit" class="btn btn-pink w-100 py-2 fw-bold">
                        <i class="fas fa-sign-in-alt me-2"></i>Login Admin
                    </button>
                </form>

                <div class="text-center mt-3">
                    <small class="text-muted">Bukan admin?
                        <a href="{{ route('login') }}" style="color:#e91e8c">Login sebagai customer</a>
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>