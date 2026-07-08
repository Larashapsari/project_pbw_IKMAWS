@extends('admin.layouts.app')
@section('title', 'Akun Pegawai')
@section('subtitle', 'Kelola akun pegawai yang bisa mengakses panel admin')

@section('topbar-action')
    <a href="{{ route('admin.pegawai.create') }}" class="btn btn-primary">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
        Tambah Pegawai
    </a>
@endsection

@section('content')
<div class="card">
    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>Email</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pegawai as $item)
                <tr>
                    <td>{{ $item->nama_pegawai }}</td>
                    <td>{{ $item->email }}</td>
                    <td class="actions">
                        <a href="{{ route('admin.pegawai.edit', $item->id_pegawai) }}" class="btn btn-outline btn-sm">Edit</a>
                        <form method="POST" action="{{ route('admin.pegawai.destroy', $item->id_pegawai) }}" onsubmit="return confirm('Hapus akun pegawai \'{{ $item->nama_pegawai }}\'?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="empty">Belum ada akun pegawai.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
