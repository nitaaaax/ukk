<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengaduan Sarana Sekolah</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f5f6fa;
        }

        .sidebar {
            width: 220px;
            height: 100vh;
            background: white;
            border-right: 1px solid #ddd;
            position: fixed;
        }

        .sidebar a {
            display: block;
            padding: 12px 20px;
            color: #333;
            text-decoration: none;
        }

        .sidebar a:hover {
            background: #f0f0f0;
        }

        .topbar {
            height: 60px;
            background: #3B5BDB;
            color: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
            margin-left: 220px;
        }

        .content {
            margin-left: 220px;
            padding: 20px;
        }

        .card-custom {
            background: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.05);
        }
    </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <h5 class="p-3">🏫 Pengaduan</h5>

    <a href="{{ route('dashboard.siswa') }}">Dashboard</a>
    <a href="#">Pengajuan</a>
    <a href="#">Histori</a>
</div>

<!-- Topbar -->
<div class="topbar">
    <div>Pengaduan Sarana Sekolah</div>

    <div>
        {{ auth()->user()->name }}

        <form action="{{ route('logout') }}" method="POST" class="d-inline">
            @csrf
            <button class="btn btn-sm btn-light">Logout</button>
        </form>
    </div>
</div>

<!-- Content -->
<div class="content">
    @yield('content')
</div>

</body>
</html>