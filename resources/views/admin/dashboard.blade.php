@extends('layouts.app')

@section('content')

<style>
    /* Custom Styling khusus konten dashboard Admin */
    .page-title {
        font-size: 2rem;
        font-weight: 800;
        margin-bottom: 30px;
    }

    .card-custom {
        background: white;
        border-radius: 15px;
        padding: 30px 40px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.03);
        border: none;
        margin-bottom: 25px;
    }

    /* Filter Styling */
    .filter-container {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 25px;
        font-weight: 800;
        font-size: 0.95rem;
    }

    .filter-select {
        padding: 2px 8px;
        border-radius: 4px;
        border: 1px solid #777;
        font-size: 0.85rem;
        color: #111;
        outline: none;
        background-color: white;
        font-weight: 600;
    }

    /* Efek fokus/biru pada dropdown Status seperti di gambar */
    .filter-select.active-filter {
        border-color: #3b71f5;
        border-width: 2px;
    }

    /* Table Styling */
    .table-custom { margin-top: 15px; }
    .table-custom thead { background-color: #3b71f5; color: white; }
    .table-custom thead th { border: none; font-weight: 600; padding: 12px; vertical-align: middle; }
    .table-custom thead th:first-child { border-top-left-radius: 8px; }
    .table-custom thead th:last-child { border-top-right-radius: 8px; }
    
    .table-custom tbody td {
        padding: 15px 12px;
        font-weight: 700;
        vertical-align: middle;
        border-bottom: 1px solid #ccc; /* Garis bawah tabel dibuat sedikit lebih tegas */
        color: #222;
    }

    /* Button Detail Styling */
    .btn-detail {
        background-color: #3b71f5;
        color: white;
        font-weight: 700;
        border-radius: 20px;
        padding: 6px 25px;
        font-size: 0.95rem;
        border: none;
        text-decoration: none;
        display: inline-block;
    }
    
    .btn-detail:hover { 
        background-color: #2b5bc7; 
        color: white; 
    }
</style>

<h1 class="page-title">Selamat Datang, {{ auth()->user()->name ?? 'Admin' }}!</h1>

<div class="card-custom">
    <h3 class="fw-bold mb-4">Daftar Pengajuan</h3>

    <div class="filter-container">
        <span>Filter:</span>
        <select class="filter-select"><option>Tanggal</option></select>
        <select class="filter-select"><option>Siswa</option></select>
        <select class="filter-select"><option>Kategori</option></select>
        <select class="filter-select"><option>Lokasi</option></select>
        <select class="filter-select active-filter"><option>Status</option></select>
    </div>

    <div class="table-responsive">
        <table class="table table-custom text-center mb-0">
            <thead>
                <tr>
                    <th class="text-start ps-4">Nama Siswa</th>
                    <th class="text-start">Judul Pengaduan</th>
                    <th>Kategori</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                {{-- Data Dummy Sesuai Gambar --}}
                <tr>
                    <td class="text-start ps-4">Ratu Keysha</td>
                    <td class="text-start">Kerusakan kursi kelas</td>
                    <td>Ruang Kelas</td>
                    <td><a href="#" class="btn-detail shadow-sm">Detail</a></td>
                </tr>
                <tr>
                    <td class="text-start ps-4">Ester Winoto</td>
                    <td class="text-start">Toilet tersumbat</td>
                    <td>Kamar mandi</td>
                    <td><a href="#" class="btn-detail shadow-sm">Detail</a></td>
                </tr>
                <tr>
                    <td class="text-start ps-4">Aulia Safitri</td>
                    <td class="text-start">Lampu kelas mati</td>
                    <td>Ruang Kelas</td>
                    <td><a href="#" class="btn-detail shadow-sm">Detail</a></td>
                </tr>
                <tr>
                    <td class="text-start ps-4">Ratu Keysha</td>
                    <td class="text-start">Kerusakan kursi kelas</td>
                    <td>Ruang Kelas</td>
                    <td><a href="#" class="btn-detail shadow-sm">Detail</a></td>
                </tr>

                {{-- Nanti aktifkan blok kode loop ini jika datanya sudah siap dari Controller
                @foreach ($pengaduans as $item)
                    <tr>
                        <td class="text-start ps-4">{{ $item->siswa->name }}</td>
                        <td class="text-start">{{ $item->judul }}</td>
                        <td>{{ $item->kategori }}</td>
                        <td><a href="{{ route('admin.pengaduan.detail', $item->id) }}" class="btn-detail shadow-sm">Detail</a></td>
                    </tr>
                @endforeach
                --}}
            </tbody>
        </table>
    </div>
</div>

@endsection