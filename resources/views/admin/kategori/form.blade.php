@extends('admin.layouts.app')
@section('title', $kategori ? 'Edit Kategori' : 'Tambah Kategori')

@section('content')
<div class="card form-card">
    <form method="POST"
          action="{{ $kategori ? route('admin.kategori.update', $kategori->id_kategori) : route('admin.kategori.store') }}"
          enctype="multipart/form-data">
        @csrf
        @if($kategori)
            @method('PUT')
        @endif

        <div class="form-group">
            <label for="nama_kategori">Nama Kategori</label>
            <input type="text" id="nama_kategori" name="nama_kategori" class="form-control"
                   value="{{ old('nama_kategori', $kategori->nama_kategori ?? '') }}" required>
            @error('nama_kategori') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="gambar_kategori">Gambar Kategori</label>
            @if($kategori && $kategori->gambar_kategori_url)
                <div class="current-img">
                    <img src="{{ $kategori->gambar_kategori_url }}" alt="{{ $kategori->nama_kategori }}">
                    <span class="hint">Gambar saat ini. Unggah file baru untuk menggantinya.</span>
                </div>
            @endif
            <input type="file" id="gambar_kategori" name="gambar_kategori" class="form-control" accept="image/*" {{ $kategori ? '' : 'required' }}>
            @error('gambar_kategori') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">{{ $kategori ? 'Simpan Perubahan' : 'Tambah Kategori' }}</button>
            <a href="{{ route('admin.kategori.index') }}" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection
