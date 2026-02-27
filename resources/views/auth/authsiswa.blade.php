<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Siswa - Pengaduan Sarana Sekolah</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Bootstrap CDN --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6fb;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .login-card {
            width: 400px;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            background: white;
        }

        .btn-login {
            background: linear-gradient(to right, #667eea, #764ba2);
            color: white;
            border-radius: 30px;
        }

        .btn-login:hover {
            opacity: 0.9;
        }
    </style>
</head>
<body>

<div class="login-card">

    <div class="text-center mb-4">
        <h4 class="fw-bold text-primary">🏫Pengaduan Sarana Sekolah</h4>
        <p class="text-muted">Silakan login terlebih dahulu</p>
    </div>

    {{-- Alert Error --}}
    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{  route ('login.proses')}}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="text" name="email" class="form-control" placeholder="Masukkan Email" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Masukkan Password" required>
        </div>

        <div class="d-grid mb-3">
            <button type="submit" class="btn btn-login">Login</button>
        </div>

        <div class="text-center">
            <a href="{{ route('login.admin') }}" class="text-decoration-none">
                Login sebagai admin →
            </a>
        </div>

    </form>
</div>

</body>
</html>