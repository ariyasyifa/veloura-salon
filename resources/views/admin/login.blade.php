<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin | Veloura</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #fff8fa;
            color: #633b4c;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .login-card {
            background: white;
            width: 100%;
            max-width: 410px;
            padding: 36px;
            border: 1px solid #f0e3e7;
            border-radius: 18px;
            box-shadow: 0 10px 35px rgba(99,59,76,.07);
        }
        .brand {
            letter-spacing: 4px;
            font-size: 25px;
            font-weight: 700;
        }
        .form-control {
            padding: 12px;
            border-color: #ead9df;
        }
        .btn-veloura {
            background: #633b4c;
            color: white;
            padding: 12px;
        }
        .btn-veloura:hover {
            background: #85566a;
            color: white;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="text-center mb-4">
            <div class="brand">VELOURA</div>
            <p class="text-secondary mt-2">Admin Salon Kecantikan</p>
            <hr>
            <h5 class="fw-bold">Masuk ke Dashboard</h5>
            <p class="small text-secondary">Silakan login menggunakan akun admin.</p>
        </div>

        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                Periksa kembali username dan password.
            </div>
        @endif

        <form action="{{ route('admin.login.proses') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control"
                       value="{{ old('username') }}" required autofocus>
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-veloura w-100">Login</button>

            <a href="{{ route('home') }}" class="btn btn-light w-100 mt-2">
                Kembali ke Halaman Utama
            </a>
        </form>
    </div>
</body>
</html>
