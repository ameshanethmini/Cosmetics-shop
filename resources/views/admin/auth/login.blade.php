<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login - {{ config('app.name') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --admin-primary: #E60023; --admin-primary-dark: #c41223; --admin-text: #2d3748; --admin-border: #eef0f4; }
        body { font-family: 'Inter', sans-serif; background: #f5f6f8; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 1rem; }
        .login-card { max-width: 400px; width: 100%; border: 1px solid var(--admin-border); border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.06); }
        .login-card .card-body { padding: 2rem; }
        .login-brand { text-align: center; margin-bottom: 1.5rem; }
        .login-brand img { max-height: 48px; width: auto; max-width: 180px; }
        .login-brand .login-sub { display: block; margin-top: 0.35rem; font-size: 0.85rem; color: #718096; font-weight: 600; }
        .btn-primary { background: var(--admin-primary); border-color: var(--admin-primary); }
        .btn-primary:hover { background: var(--admin-primary-dark); border-color: var(--admin-primary-dark); }
        .form-control:focus { border-color: var(--admin-primary); box-shadow: 0 0 0 3px rgba(230,0,35,0.12); }
        .alert-danger { background: #fee2e2; border-color: #fecaca; color: #991b1b; }
    </style>
</head>
<body>
    <div class="card login-card">
        <div class="card-body">
            <div class="login-brand">
                <img src="{{ asset('images/logo.png') }}" alt="{{ config('app.name') }}">
                <span class="login-sub">Admin Login</span>
            </div>
            @if($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif
            <form method="POST" action="{{ route('admin.login') }}">
                @csrf
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="form-group form-check">
                    <input type="checkbox" name="remember" class="form-check-input" id="remember">
                    <label class="form-check-label" for="remember">Remember me</label>
                </div>
                <button type="submit" class="btn btn-primary btn-block btn-lg">Login</button>
            </form>
            <p class="text-center text-muted small mt-3 mb-0"><a href="{{ url('/') }}" class="text-muted">← Back to store</a></p>
        </div>
    </div>
</body>
</html>
