@extends('admin.layouts.app')
@section('title', 'Dashboard')
@section('subtitle', 'Ringkasan aktivitas katalog Anda')

@section('content')
<div class="stats-grid">
    <div class="card stat-card">
        <div class="num">{{ $totalProduk }}</div>
        <div class="label">Total Produk</div>
    </div>
    <div class="card stat-card">
        <div class="num">{{ $totalKategori }}</div>
        <div class="label">Total Kategori</div>
    </div>
    @if($isOwner)
        <div class="card stat-card">
            <div class="num">{{ $totalPegawai }}</div>
            <div class="label">Total Pegawai</div>
        </div>
    @endif
</div>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>Produk Terbaru</th>
                <th>Kategori</th>
                <th>Ditambahkan Oleh</th>
            </tr>
        </thead>
        <tbody>
            @forelse($produkTerbaru as $item)
                <tr>
                    <td>{{ $item->nama_produk }}</td>
                    <td>{{ $item->kategori->nama_kategori ?? '-' }}</td>
                    <td>{{ $item->ditambahkan_oleh }}</td>
                </tr>
            @empty
                <tr><td colspan="3" class="empty">Belum ada produk.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
