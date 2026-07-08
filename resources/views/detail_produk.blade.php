@extends('layouts.app')
@section('title', $produk->nama_produk . ' – Artha Wangsa Sentosa ')
@push('styles')
<style>
    .detail-page { max-width: 1200px; margin: 0 auto; padding: 2.5rem 2rem 5rem; }
    .breadcrumb { display: flex; align-items: center; gap: .5rem; margin-bottom: 2.5rem; font-size: .82rem; color: var(--light); }
    .breadcrumb a { color: var(--mid); text-decoration: none; }
    .breadcrumb a:hover { color: var(--copper); }
    .product-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 5rem; align-items: start; }
    .gallery { position: sticky; top: 90px; }
    .main-image { border-radius: var(--radius); overflow: hidden; background: var(--sand); aspect-ratio: 1; box-shadow: var(--shadow-md); display: flex; align-items: center; justify-content: center; min-height: 400px; }
    .main-image img { width: 100%; height: 100%; object-fit: cover; }
    .main-image svg { width: 80px; height: 80px; color: var(--light); }
    .product-kat { display: inline-block; font-size: .75rem; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; color: var(--copper); background: rgba(200,121,65,.1); padding: .35rem .85rem; border-radius: 50px; margin-bottom: 1rem; }
    .product-info h1 { font-family: 'Playfair Display', serif; font-size: clamp(1.75rem, 3vw, 2.4rem); font-weight: 700; line-height: 1.2; margin-bottom: 1rem; }
    .price-block { display: flex; align-items: center; gap: 1rem; margin-bottom: 1.5rem; padding: 1.25rem 1.5rem; background: var(--cream); border-radius: var(--radius-sm); border-left: 4px solid var(--copper); }
    .price-label { font-size: .78rem; color: var(--mid); }
    .price-main { font-size: 1.8rem; font-weight: 700; font-family: 'Playfair Display', serif; }
    .desc-block { margin-bottom: 2rem; }
    .desc-block h3 { font-size: .8rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: var(--mid); margin-bottom: .75rem; }
    .desc-block p { color: var(--mid); font-size: .95rem; line-height: 1.8; }
    .specs-grid { display: grid; grid-template-columns: repeat(2,1fr); gap: .75rem; margin-bottom: 2rem; }
    .spec-item { background: var(--cream); border-radius: var(--radius-sm); padding: .75rem 1rem; display: flex; align-items: center; gap: .6rem; font-size: .82rem; }
    .spec-item svg { width: 15px; height: 15px; color: var(--copper); flex-shrink: 0; }
    .order-block { background: var(--white); border: 1.5px solid var(--sand); border-radius: var(--radius); padding: 1.75rem; margin-bottom: 1.5rem; }
    .order-block h3 { font-family: 'Playfair Display', serif; font-size: 1.1rem; margin-bottom: 1.25rem; }
    .form-group { margin-bottom: 1rem; }
    .form-group label { display: block; font-size: .8rem; font-weight: 600; margin-bottom: .4rem; }
    .form-group input, .form-group textarea { width: 100%; padding: .7rem 1rem; border: 1.5px solid var(--sand); border-radius: var(--radius-sm); font-family: 'Inter', sans-serif; font-size: .875rem; color: var(--charcoal); background: var(--cream); transition: border-color .2s; resize: none; }
    .form-group input:focus, .form-group textarea:focus { outline: none; border-color: var(--walnut); background: var(--white); }
    .qty-control { display: flex; align-items: center; gap: .5rem; }
    .qty-btn { width: 36px; height: 36px; border: 1.5px solid var(--sand); background: var(--white); border-radius: var(--radius-sm); font-size: 1.1rem; font-weight: 600; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all .2s; }
    .qty-btn:hover { border-color: var(--walnut); }
    .qty-input { width: 60px !important; text-align: center; font-weight: 600 !important; }
    .cta-stack { display: flex; flex-direction: column; gap: .75rem; }
    .btn-order-wa { display: flex; align-items: center; justify-content: center; gap: .6rem; background: #25D366; color: white; padding: 1rem 1.5rem; border-radius: 50px; font-size: 1rem; font-weight: 700; text-decoration: none; transition: all .2s; box-shadow: 0 4px 16px rgba(37,211,102,.3); }
    .btn-order-wa:hover { background: #1ebe5d; transform: translateY(-2px); }
    .btn-tanya-wa { display: flex; align-items: center; justify-content: center; gap: .6rem; background: transparent; color: var(--charcoal); border: 1.5px solid var(--sand); padding: .8rem 1.5rem; border-radius: 50px; font-size: .9rem; font-weight: 600; text-decoration: none; transition: all .2s; }
    .btn-tanya-wa:hover { border-color: #25D366; color: #25D366; }
    .trust-badges { display: grid; grid-template-columns: repeat(3,1fr); gap: .75rem; margin-top: 1.25rem; }
    .badge { text-align: center; padding: .75rem .5rem; background: var(--cream); border-radius: var(--radius-sm); }
    .badge svg { width: 20px; height: 20px; color: var(--copper); display: block; margin: 0 auto .3rem; }
    .badge span { font-size: .7rem; color: var(--mid); font-weight: 500; }
    .related-section { margin-top: 5rem; padding-top: 3rem; border-top: 1.5px solid var(--sand); }
    .related-section h2 { font-family: 'Playfair Display', serif; font-size: 1.6rem; font-weight: 700; margin-bottom: 2rem; }
    .related-grid { display: grid; grid-template-columns: repeat(4,1fr); gap: 1.25rem; }
    .related-card { border-radius: var(--radius); overflow: hidden; background: var(--white); box-shadow: var(--shadow); text-decoration: none; color: inherit; transition: transform .2s; display: block; }
    .related-card:hover { transform: translateY(-4px); }
    .related-card-img { height: 160px; background: var(--sand); display: flex; align-items: center; justify-content: center; overflow: hidden; }
    .related-card-img img { width: 100%; height: 100%; object-fit: cover; }
    .related-card-img svg { width: 40px; height: 40px; color: var(--light); }
    .related-card-body { padding: 1rem; }
    .related-card-body h4 { font-family: 'Playfair Display', serif; font-size: .9rem; font-weight: 600; margin-bottom: .3rem; }
    .related-card-body .harga { font-size: .82rem; font-weight: 700; color: var(--copper); }
    @media (max-width: 900px) { .product-grid { grid-template-columns: 1fr; gap: 2rem; } .gallery { position: static; } .related-grid { grid-template-columns: repeat(2,1fr); } }
    @media (max-width: 560px) { .specs-grid { grid-template-columns: 1fr; } }
</style>
@endpush
@section('content')
<div class="detail-page">
    <nav class="breadcrumb">
        <a href="/">Home</a> <span>/</span>
        <a href="/produk">Koleksi</a> <span>/</span>
        <span>{{ $produk->nama_produk }}</span>
    </nav>
    <div class="product-grid">
        <div class="gallery">
            <div class="main-image">
                @if($produk->gambar_produk)
                    <img src="{{ asset('storage/'.$produk->gambar_produk) }}" alt="{{ $produk->nama_produk }}">
                @else
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                @endif
            </div>
        </div>
        <div class="product-info">
            @if($produk->kategori)<span class="product-kat">{{ $produk->kategori->nama_kategori }}</span>@endif
            <h1>{{ $produk->nama_produk }}</h1>
            @if($produk->deskripsi)
            <div class="desc-block">
                <h3>Deskripsi Produk</h3>
                <p>{{ $produk->deskripsi }}</p>
            </div>
            @endif
            <div class="specs-grid">
                <div class="spec-item"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg> Material premium</div>
                <div class="spec-item"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg> Pengiriman ke seluruh Indonesia</div>
                <div class="spec-item"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg> Garansi kualitas</div>
                <div class="spec-item"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg> Harga terbaik</div>
            </div>
            <div class="order-block">
                <h3>Pesan Sekarang</h3>
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" id="nama_customer" placeholder="Masukkan nama Anda">
                </div>
                <div class="form-group">
                    <label>Jumlah</label>
                    <div class="qty-control">
                        <button class="qty-btn" onclick="changeQty(-1)">−</button>
                        <input type="number" id="qty" class="qty-input" value="1" min="1">
                        <button class="qty-btn" onclick="changeQty(1)">+</button>
                    </div>
                </div>
                <div class="form-group">
                    <label>Catatan (opsional)</label>
                    <textarea id="catatan" rows="2" placeholder="Warna, ukuran, atau permintaan khusus..."></textarea>
                </div>
            </div>
            <div class="cta-stack">
                <a href="#" onclick="orderWA(event)" class="btn-order-wa">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347"/></svg>
                    Order via WhatsApp
                </a>
                <a href="#" onclick="tanyaWA(event)" class="btn-tanya-wa">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347"/></svg>
                    Tanya Dulu via WhatsApp
                </a>
            </div>
            <div class="trust-badges">
                <div class="badge"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg><span>Aman & Terpercaya</span></div>
                <div class="badge"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg><span>Pengiriman Cepat</span></div>
                <div class="badge"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M21 10c0 7-9 13-9 13S3 17 3 10a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg><span>Se-Indonesia</span></div>
            </div>
        </div>
    </div>

    @if(isset($related) && $related->count())
    <div class="related-section">
        <h2>Produk Lainnya</h2>
        <div class="related-grid">
            @foreach($related->take(4) as $item)
            <a href="/produk/{{ $item->id_produk }}" class="related-card">
                <div class="related-card-img">
@if($item->id_produk == 4)
    <img src="{{ asset('storage/produk/pintu1.jpeg') }}" alt="{{ $item->nama_produk }}">
@elseif($item->id_produk == 5)
    <img src="{{ asset('storage/produk/pintu2.jpeg') }}" alt="{{ $item->nama_produk }}">
    @elseif($item->id_produk == 6)
    <img src="{{ asset('storage/produk/jendela1.jpeg') }}" alt="{{ $item->nama_produk }}">
    @elseif($item->id_produk == 7)
    <img src="{{ asset('storage/produk/jendela2.jpeg') }}" alt="{{ $item->nama_produk }}">
    @elseif($item->id_produk == 8)
    <img src="{{ asset('storage/produk/kusen1.jpeg') }}" alt="{{ $item->nama_produk }}">
@elseif($item->id_produk == 9)
    <img src="{{ asset('storage/produk/kusen2.jpeg') }}" alt="{{ $item->nama_produk }}">
@elseif($item->gambar_produk) 
    <img src="{{ asset('storage/'.$item->gambar_produk) }}" alt="{{ $item->nama_produk }}">
@else
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2"/></svg>
@endif
            </div>
                <div class="related-card-body">
                    <h4>{{ $item->nama_produk }}</h4>
                </div>
            </a>
            @endforeach
        </div>
    </div>
    @endif
</div>

<script>
    const nomorWA = '6287850307707'; // ← GANTI dengan nomor WA kamu
    const namaProduk = @json($produk->nama_produk);
    const hargaProduk = 'Rp {{ number_format($produk->harga, 0, ",", ".") }}';

    function changeQty(delta) {
        const input = document.getElementById('qty');
        let val = parseInt(input.value) + delta;
        input.value = val < 1 ? 1 : val;
    }

    function orderWA(e) {
        e.preventDefault();
        const nama = document.getElementById('nama_customer').value.trim();
        const qty  = document.getElementById('qty').value;
        const cat  = document.getElementById('catatan').value.trim();
        if (!nama) {
            const inp = document.getElementById('nama_customer');
            inp.style.borderColor = '#C87941';
            inp.focus();
            return;
        }
        let pesan = `Halo Artha Wangsa Sentosa! 👋\n\nSaya ingin memesan:\n🪑 *${namaProduk}*\n💰 Harga: ${hargaProduk}\n📦 Jumlah: ${qty} pcs`;
        if (cat) pesan += `\n📝 Catatan: ${cat}`;
        pesan += `\n\n👤 Nama: ${nama}\n\nMohon konfirmasi ketersediaan dan pengirimannya ya, terima kasih!`;
        window.open(`https://wa.me/${nomorWA}?text=${encodeURIComponent(pesan)}`, '_blank');
    }

    function tanyaWA(e) {
        e.preventDefault();
        const pesan = `Halo Artha Wangsa Sentosa! 👋\n\nSaya tertarik dengan produk *${namaProduk}* (${hargaProduk}).\n\nBoleh tanya-tanya dulu? 😊`;
        window.open(`https://wa.me/${nomorWA}?text=${encodeURIComponent(pesan)}`, '_blank');
    }

    document.getElementById('nama_customer').addEventListener('input', function() {
        this.style.borderColor = '';
    });
</script>
@endsection