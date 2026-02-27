<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengaduan Sarana Sekolah</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #EAF1FA; /* Warna background biru muda */
            font-family: 'Nunito', sans-serif;
            color: #111;
        }

        /* Topbar Styling */
        .topbar {
            height: 70px;
            background-color: #3b71f5; /* Warna biru navbar */
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1030;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
        }

        .brand-logo {
            display: flex;
            align-items: center;
            font-size: 1.5rem;
            font-weight: 700;
        }

        .user-pill {
            background: white;
            border-radius: 50px;
            padding: 5px 20px;
            display: flex;
            align-items: center;
            color: #333;
            font-weight: 700;
            font-size: 0.95rem;
        }

        .user-pill .divider {
            height: 20px;
            width: 2px;
            background-color: #ddd;
            margin: 0 15px;
        }

        .logout-btn {
            color: #3b71f5;
            text-decoration: none;
            background: none;
            border: none;
            font-weight: 700;
            padding: 0;
        }

        /* Sidebar Styling */
        .sidebar {
            width: 240px;
            height: calc(100vh - 70px);
            background: white;
            position: fixed;
            top: 70px;
            left: 0;
            border-top-right-radius: 15px; /* Sedikit melengkung seperti di gambar */
            padding-top: 20px;
            box-shadow: 2px 0 10px rgba(0,0,0,0.02);
        }

        .sidebar a {
            display: flex;
            align-items: center;
            padding: 12px 25px;
            color: #333;
            text-decoration: none;
            font-weight: 700;
            font-size: 1.05rem;
            margin-bottom: 5px;
        }

        .sidebar a i {
            font-size: 1.3rem;
            margin-right: 15px;
        }

        .sidebar a:hover {
            background-color: #f8f9fa;
        }

        .sidebar a.active {
            background-color: #f4f4f4;
            border-left: 5px solid #111; /* Garis aktif di kiri */
        }

        /* Content Styling */
        .content {
            margin-top: 70px;
            margin-left: 240px;
            padding: 40px;
        }
    </style>
</head>
<body>

<div class="topbar">
    <div class="brand-logo">
        <i class="bi bi-bank me-2"></i> Pengaduan Sarana Sekolah
    </div>

    <div class="user-pill shadow-sm">
        <i class="bi bi-person-circle fs-5 me-2"></i>
        <span>{{ auth()->user()->name ?? 'User' }}</span>
        
        <div class="divider"></div>
        
        <form action="#" method="POST" class="m-0 p-0">
            @csrf
            <button type="submit" class="logout-btn">Logout</button>
        </form>
    </div>
</div>

<div class="sidebar">
    <a href="{{ route('siswa.dashboard') ?? '#' }}" class="active">
        <i class="bi bi-list-ul"></i> Dashboard
    </a>
    <a href="#">
        <i class="bi bi-megaphone-fill"></i> Pengajuan<br>Aspirasi
    </a>
    <a href="#">
        <i class="bi bi-clock-history"></i> Histori
    </a>
</div>

<div class="content">
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>