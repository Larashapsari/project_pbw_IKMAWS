@extends('admin.layouts.app')
@section('title', 'Kategori')
@section('subtitle', 'Kelola kategori produk')

@section('topbar-action')
    <a href="{{ route('admin.kategori.create') }}" class="btn btn-primary">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
        Tambah Kategori
    </a>
@endsection

@section('content')
<div class="card">
    <table>
        <thead>
            <tr>
                <th>Gambar</th>
                <th>Nama Kategori</th>
                <th>Jumlah Produk</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($kategori as $item)
                <tr>
                    <td>
                        @if($item->gambar_kategori_url)
                            <img src="{{ $item->gambar_kategori_url }}" alt="{{ $item->nama_kategori }}" class="thumb">
                        @else
                            <div class="thumb"></div>
                        @endif
                    </td>
                    <td>{{ $item->nama_kategori }}</td>
                    <td>{{ $item->produk_count }}</td>
                    <td class="actions">
                        <a href="{{ route('admin.kategori.edit', $item->id_kategori) }}" class="btn btn-outline btn-sm">Edit</a>
                        <form method="POST" action="{{ route('admin.kategori.destroy', $item->id_kategori) }}" onsubmit="return confirm('Hapus kategori \'{{ $item->nama_kategori }}\'?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="empty">Belum ada kategori.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
