@extends('admin.layouts.app')
@section('title', 'Produk')
@section('subtitle', 'Kelola katalog produk')

@section('topbar-action')
    <a href="{{ route('admin.produk.create') }}" class="btn btn-primary">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
        Tambah Produk
    </a>
@endsection

@section('content')
<div class="card">
    <table>
        <thead>
            <tr>
                <th>Gambar</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
              
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($produk as $item)
                <tr>
                    <td>
                        @if($item->gambar_produk)
                            <img src="{{ asset('storage/'.$item->gambar_produk) }}" alt="{{ $item->nama_produk }}" class="thumb">
                        @else
                            <div class="thumb"></div>
                        @endif
                    </td>
                    <td>{{ $item->nama_produk }}</td>
                    <td>{{ $item->kategori->nama_kategori ?? '-' }}</td>
                   
                    <td class="actions">
                        <a href="{{ route('admin.produk.edit', $item->id_produk) }}" class="btn btn-outline btn-sm">Edit</a>
                        <form method="POST" action="{{ route('admin.produk.destroy', $item->id_produk) }}" onsubmit="return confirm('Hapus produk \'{{ $item->nama_produk }}\'?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="empty">
                        <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                        Belum ada produk. Klik "Tambah Produk" untuk mulai mengisi katalog.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
