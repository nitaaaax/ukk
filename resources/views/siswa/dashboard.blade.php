@extends('layouts.app')

@section('content')

<style>
    .page-title {
        font-size: 2rem;
        font-weight: 800;
        margin-bottom: 30px;
    }

    .card-custom {
        background: white;
        border-radius: 15px;
        padding: 25px 30px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.03);
        border: none;
        margin-bottom: 25px;
    }

    .btn-ajukan {
        background-color: #1e81ed;
        color: white;
        font-weight: 700;
        border-radius: 8px;
        padding: 10px 20px;
        border: none;
    }

    .btn-ajukan:hover {
        background-color: #1668c2;
        color: white;
    }

    .btn-lihat {
        background-color: #1e81ed;
        color: white;
        font-weight: 600;
        border-radius: 20px;
        padding: 5px 15px;
        font-size: 0.9rem;
        text-decoration: none;
    }

    .btn-lihat:hover {
        background-color: #1668c2;
        color: white;
    }

    .table-custom thead {
        background-color: #1e81ed;
        color: white;
    }

    .badge-menunggu {
        background-color: #f1f5f9;
        color: #64748b;
        padding: 6px 12px;
    }

    .badge-diproses {
        background-color: #fef3c7;
        color: #d97706;
        padding: 6px 12px;
    }

    .badge-selesai {
        background-color: #dcfce7;
        color: #16a34a;
        padding: 6px 12px;
    }
</style>

<h1 class="page-title">
    Selamat Datang, {{ auth()->user()->name }}!
</h1>

<!-- Card Ajukan -->
<div class="card-custom d-flex justify-content-between align-items-center">
    <div>
        <h3 class="fw-bold mb-1">Ajukan Aspirasi</h3>
        <p class="text-muted mb-0">
            Laporkan kondisi sarana sekolah yang perlu diperbaiki
        </p>
    </div>

    <a href="#" class="btn btn-ajukan">
        + Ajukan Aspirasi
    </a>
</div>

<!-- History -->
<div class="card-custom">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold mb-0">History Aspirasi</h3>
        <a href="#" class="btn-lihat">Lihat lebih lengkap</a>
    </div>

    <div class="table-responsive">
        <table class="table table-custom align-middle">
            <thead>
                <tr>
                    <th>Kategori</th>
                    <th>Lokasi</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($aspirasis as $item)
                    <tr>
                        <td>{{ $item->kategori }}</td>

                        <td>{{ $item->lokasi }}</td>

                        <td>
                            {{ $item->created_at 
                                ? \Carbon\Carbon::parse($item->created_at)->format('d M Y') 
                                : '-' }}
                        </td>

                        <td>
                            @if ($item->status == 'menunggu')
                                <span class="badge badge-menunggu">Menunggu</span>
                            @elseif ($item->status == 'diproses')
                                <span class="badge badge-diproses">Diproses</span>
                            @else
                                <span class="badge badge-selesai">Selesai</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">
                            Belum ada aspirasi
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection