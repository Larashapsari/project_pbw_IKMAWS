@extends('layouts.app')
@section('title', 'Koleksi Produk – InteriorStudio')
@push('styles')
<style>
    .page-header { background: var(--cream); padding: 4rem 2rem 3rem; text-align: center; border-bottom: 1.5px solid var(--sand); }
    .page-header h1 { font-family: 'Playfair Display', serif; font-size: clamp(2rem, 4vw, 3rem); font-weight: 700; margin-bottom: .75rem; }
    .page-header p { color: var(--mid); max-width: 440px; margin: 0 auto; }
    .breadcrumb { display: flex; align-items: center; justify-content: center; gap: .5rem; margin-top: 1rem; font-size: .82rem; color: var(--light); }
    .breadcrumb a { color: var(--mid); text-decoration: none; }
    .breadcrumb a:hover { color: var(--copper); }
    .produk-main { max-width: 1200px; margin: 0 auto; padding: 3rem 2rem 5rem; }
    .filter-bar { display: flex; align-items: center; justify-content: space-between; margin-bottom: 2.5rem; flex-wrap: wrap; gap: 1rem; }
    .filter-info { font-size: .875rem; color: var(--mid); }
    .filter-info strong { color: var(--charcoal); }
    .sort-select { appearance: none; background: var(--white); border: 1.5px solid var(--sand); border-radius: var(--radius-sm); padding: .5rem 2rem .5rem 1rem; font-family: 'Inter', sans-serif; font-size: .875rem; color: var(--charcoal); cursor: pointer; }
    .sort-select:focus { outline: none; border-color: var(--walnut); }
    .produk-grid { display: grid; grid-template-columns: repeat(3,1fr); gap: 2rem; }
    .produk-card { border-radius: var(--radius); overflow: hidden; background: var(--white); box-shadow: var(--shadow); transition: transform .25s, box-shadow .25s; text-decoration: none; color: inherit; display: block; }
    .produk-card:hover { transform: translateY(-5px); box-shadow: var(--shadow-md); }
    .produk-card-img { height: 240px; overflow: hidden; background: var(--sand); display: flex; align-items: center; justify-content: center; position: relative; }
    .produk-card-img img { width: 100%; height: 100%; object-fit: cover; transition: transform .4s; }
    .produk-card:hover .produk-card-img img { transform: scale(1.05); }
    .produk-card-img svg { width: 56px; height: 56px; color: var(--light); }
    .produk-badge { position: absolute; top: 1rem; left: 1rem; background: var(--copper); color: white; font-size: .7rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; padding: .3rem .7rem; border-radius: 50px; }
    .produk-card-body { padding: 1.25rem; }
    .produk-card-body .kat { font-size: .72rem; font-weight: 600; letter-spacing: .08em; text-transform: uppercase; color: var(--copper); margin-bottom: .35rem; }
    .produk-card-body h3 { font-family: 'Playfair Display', serif; font-size: 1.05rem; font-weight: 600; margin-bottom: .35rem; }
    .produk-card-body .desc { font-size: .82rem; color: var(--light); margin-bottom: 1rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    .produk-card-footer { display: flex; align-items: center; justify-content: space-between; }
    .produk-card-footer .harga { font-size: 1.05rem; font-weight: 700; }
    .btn-detail { font-size: .8rem; font-weight: 600; color: var(--copper); background: rgba(200,121,65,.1); padding: .4rem .9rem; border-radius: 50px; text-decoration: none; transition: all .2s; }
    .btn-detail:hover { background: var(--copper); color: white; }
    .empty-state { grid-column: 1/-1; text-align: center; padding: 5rem 2rem; }
    .empty-state h3 { font-family: 'Playfair Display', serif; font-size: 1.5rem; margin-bottom: .5rem; }
    .empty-state p { color: var(--mid); margin-bottom: 1.5rem; }
    @media (max-width: 900px) { .produk-grid { grid-template-columns: repeat(2,1fr); } }
    @media (max-width: 560px) { .produk-grid { grid-template-columns: 1fr; } }
</style>
@endpush
@section('content')
<div class="page-header">
    <h1>Koleksi Kami</h1>
    <p>Temukan furniture dan dekorasi terbaik untuk rumah impian Anda</p>
    <div class="breadcrumb"><a href="/">Home</a> <span>/</span> <span>Koleksi</span></div>
</div>
<div class="produk-main">
    <div class="filter-bar">
        <div class="filter-info">Menampilkan <strong>{{ $produk->count() }} produk</strong></div>
    </div>
    <div class="produk-grid">
        @forelse($produk as $index => $item)
        <a href="/produk/{{ $item->id_produk }}" class="produk-card">
            <div class="produk-card-img">
                @if($index < 3)<span class="produk-badge">Baru</span>@endif
                @if($item->gambar_produk)
                    <img src="{{ asset('storage/'.$item->gambar_produk) }}" alt="{{ $item->nama_produk }}">
                @else
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                @endif
            </div>
            <div class="produk-card-body">
                @if($item->kategori)<div class="kat">{{ $item->kategori->nama_kategori }}</div>@endif
                <h3>{{ $item->nama_produk }}</h3>
                @if($item->deskripsi)<div class="desc">{{ $item->deskripsi }}</div>@endif
                <div class="produk-card-footer">
                    <span class="btn-detail">Lihat Detail</span>
                </div>
            </div>
        </a>
        @empty
        <div class="empty-state">
            <h3>Belum Ada Produk</h3>
            <p>Produk akan segera hadir. Hubungi kami untuk info lebih lanjut.</p>
            <a href="https://wa.me/6287850307707" target="_blank" class="btn btn-primary">Tanya via WhatsApp</a>
        </div>
        @endforelse
    </div>
</div>
@endsection