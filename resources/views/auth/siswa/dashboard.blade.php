@extends('layouts.app')

@section('content')

<div class="card-custom">
    <h4>Selamat Datang, {{ auth()->user()->name }}!</h4>

    <div class="mt-3">
        <a href="#" class="btn btn-primary">
            + Ajukan Aspirasi
        </a>
    </div>
</div>

<div class="card-custom mt-4">
    <h5>History Aspirasi</h5>

    <table class="table mt-3">
        <thead>
            <tr>
                <th>Kategori</th>
                <th>Tanggal</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($aspirasis as $item)
                <tr>
                    <td>{{ $item->kategori }}</td>
                    <td>{{ $item->created_at->format('d M Y') }}</td>
                    <td>
                        @if ($item->status == 'menunggu')
                            <span class="badge bg-warning">Menunggu</span>
                        @elseif ($item->status == 'diproses')
                            <span class="badge bg-info">Diproses</span>
                        @else
                            <span class="badge bg-success">Selesai</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center">
                        Belum ada aspirasi
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection