@extends('admin.layouts.app')
@section('title', $produk ? 'Edit Produk' : 'Tambah Produk')
@section('subtitle', $produk ? 'Perbarui informasi produk' : 'Isi detail produk baru untuk katalog')

@section('content')
<div class="card form-card">

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST"
          action="{{ $produk ? route('admin.produk.update', $produk->id_produk) : route('admin.produk.store') }}"
          enctype="multipart/form-data">
        @csrf
        @if($produk)
            @method('PUT')
        @endif

        <div class="form-group">
            <label for="nama_produk">Nama Produk</label>
            <input type="text" id="nama_produk" name="nama_produk" class="form-control"
                   value="{{ old('nama_produk', $produk->nama_produk ?? '') }}" required>
            @error('nama_produk') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="id_kategori">Kategori</label>
            <select id="id_kategori" name="id_kategori" class="form-control" required>
                <option value="">-- Pilih Kategori --</option>
                @foreach($kategori as $k)
                    <option value="{{ $k->id_kategori }}" {{ old('id_kategori', $produk->id_kategori ?? '') == $k->id_kategori ? 'selected' : '' }}>
                        {{ $k->nama_kategori }}
                    </option>
                @endforeach
            </select>
            @error('id_kategori') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="deskripsi">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" class="form-control" required>{{ old('deskripsi', $produk->deskripsi ?? '') }}</textarea>
            @error('deskripsi') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="gambar_produk">Gambar Produk</label>
            @if($produk && $produk->gambar_produk)
                <div class="current-img">
                    <img src="{{ asset('storage/'.$produk->gambar_produk) }}" alt="{{ $produk->nama_produk }}">
                    <span class="hint">Gambar saat ini. Unggah file baru untuk menggantinya.</span>
                </div>
            @endif
            <input type="file" id="gambar_produk" name="gambar_produk" class="form-control" accept="image/*" {{ $produk ? '' : 'required' }}>
            @error('gambar_produk') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">{{ $produk ? 'Simpan Perubahan' : 'Tambah Produk' }}</button>
            <a href="{{ route('admin.produk.index') }}" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection