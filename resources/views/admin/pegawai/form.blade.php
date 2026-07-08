@extends('admin.layouts.app')
@section('title', $pegawai ? 'Edit Pegawai' : 'Tambah Pegawai')

@section('content')
<div class="card form-card">
    <form method="POST"
          action="{{ $pegawai ? route('admin.pegawai.update', $pegawai->id_pegawai) : route('admin.pegawai.store') }}">
        @csrf
        @if($pegawai)
            @method('PUT')
        @endif

        <div class="form-group">
            <label for="nama_pegawai">Nama Pegawai</label>
            <input type="text" id="nama_pegawai" name="nama_pegawai" class="form-control"
                   value="{{ old('nama_pegawai', $pegawai->nama_pegawai ?? '') }}" required>
            @error('nama_pegawai') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" class="form-control"
                   value="{{ old('email', $pegawai->email ?? '') }}" required>
            @error('email') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">{{ $pegawai ? 'Simpan Perubahan' : 'Tambah Pegawai' }}</button>
            <a href="{{ route('admin.pegawai.index') }}" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection
