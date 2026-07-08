@extends('layouts.app')
@section('title', 'Galeri Produk – Artha Wangsa Sentosa')
@push('styles')
<style>
    :root {
        --forest     : #2A4A1E;
        --green-main : #3E6B2A;
        --green-mid  : #5E8F3E;
        --green-light: #8EBF6A;
        --sage       : #C5DBA8;
        --sage-pale  : #E8F3DA;
        --cream      : #F5F7F0;
        --ivory      : #FDFDF8;
        --gold       : #C9A227;
        --gold-bright: #E3C04A;
        --dark       : #1C2E14;
        --mid        : #5A6651;
        --border     : #D4E4C0;
    }
    *, *::before, *::after { box-sizing: border-box; }

    /* ── PAGE HEADER ─────────────────────────────────────── */
    .galeri-header {
        background: radial-gradient(135% 150% at 16% -25%, #3C5C28 0%, var(--forest) 45%, #142008 100%);
        padding: 4.5rem 2rem 3.5rem;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    .galeri-header::before {
        content: '';
        position: absolute;
        top: -60px; right: -60px;
        width: 280px; height: 280px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(142,191,106,.12) 0%, transparent 70%);
        pointer-events: none;
    }
    .galeri-header::after {
        content: '';
        position: absolute;
        bottom: -50px; left: -40px;
        width: 220px; height: 220px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(201,162,39,.16) 0%, transparent 70%);
        pointer-events: none;
    }
    .galeri-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: .5rem;
        font-size: .68rem;
        font-weight: 700;
        letter-spacing: .2em;
        text-transform: uppercase;
        color: var(--gold);
        margin-bottom: .75rem;
        position: relative;
        z-index: 1;
    }
    .galeri-eyebrow::before {
        content: '';
        width: 20px; height: 1.5px;
        background: var(--gold);
        border-radius: 2px;
        display: block;
    }
    .galeri-header h1 {
        font-family: 'Playfair Display', serif;
        font-size: clamp(2rem, 4vw, 3rem);
        font-weight: 700;
        color: #fff;
        margin-bottom: .65rem;
        position: relative;
        z-index: 1;
    }
    .galeri-header h1::after {
        content: '';
        display: block;
        width: 46px; height: 2px;
        background: var(--gold);
        margin: .9rem auto 0;
        border-radius: 2px;
    }
    .galeri-header p {
        color: rgba(255,255,255,.55);
        font-size: .9rem;
        max-width: 400px;
        margin: 0 auto;
        position: relative;
        z-index: 1;
    }

    /* ── BREADCRUMB ─────────────────────────────────────── */
    .breadcrumb {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: .5rem;
        margin-top: 1.25rem;
        font-size: .8rem;
        color: rgba(255,255,255,.4);
        position: relative;
        z-index: 1;
    }
    .breadcrumb a {
        color: rgba(255,255,255,.6);
        text-decoration: none;
        transition: color .2s;
    }
    .breadcrumb a:hover { color: var(--gold); }
    .breadcrumb span:last-child { color: var(--gold); font-weight: 600; }

    /* ── GALERI MAIN ────────────────────────────────────── */
    .galeri-main {
        max-width: 1280px;
        margin: 0 auto;
        padding: 4rem 2rem 8rem;
    }

    /* Grid rapi & seragam — semua slot ukuran sama (kotak 1:1)
       supaya barisan foto konsisten dan tidak terlihat acak. */
    .galeri-grid {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 1.25rem;
    }

    /* ── SLOT FOTO ──────────────────────────────────────── */
    .galeri-slot {
        aspect-ratio: 1 / 1;
        border-radius: 16px;
        overflow: hidden;
        background: var(--sage-pale);
        border: 1.5px solid var(--border);
        position: relative;
        transition: transform .3s, box-shadow .3s, border-color .3s;
    }
    .galeri-slot:hover {
        transform: translateY(-4px);
        box-shadow: 0 16px 36px rgba(20,32,12,.2);
        border-color: var(--gold);
    }

    /* Gambar produk (diisi sendiri) */
    .galeri-slot img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform .5s cubic-bezier(.2,.8,.2,1);
    }
    .galeri-slot:hover img { transform: scale(1.06); }

    /* Veil gradasi gelap dari bawah saat hover — kesan katalog premium */
    .galeri-slot::after {
        content: '';
        position: absolute; inset: 0;
        background: linear-gradient(180deg, transparent 50%, rgba(18,28,10,.72) 100%);
        opacity: 0;
        transition: opacity .3s;
    }
    .galeri-slot:hover::after { opacity: 1; }

    /* Ikon kaca pembesar (CSS-only, jadi penanda "lihat" saat hover) */
    .galeri-slot::before {
        content: '';
        position: absolute;
        inset: 0;
        margin: auto;
        width: 34px; height: 34px;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23F6F4EC' stroke-width='1.6' stroke-linecap='round'%3E%3Ccircle cx='11' cy='11' r='7'/%3E%3Cline x1='21' y1='21' x2='16.65' y2='16.65'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: center;
        background-size: contain;
        opacity: 0;
        transform: translateY(6px) scale(.9);
        transition: opacity .3s, transform .3s;
        z-index: 2;
        pointer-events: none;
    }
    .galeri-slot:hover::before {
        opacity: 1;
        transform: translateY(0) scale(1);
    }

    /* Placeholder saat belum ada foto */
    .galeri-slot-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: .75rem;
        color: var(--sage);
    }
    .galeri-slot-placeholder svg {
        width: 36px;
        height: 36px;
        stroke: var(--sage);
        opacity: .7;
    }
    .galeri-slot-placeholder span {
        font-size: .65rem;
        font-weight: 600;
        letter-spacing: .12em;
        text-transform: uppercase;
        color: var(--border);
    }

    /* ── RESPONSIVE ─────────────────────────────────────── */
    @media (max-width: 1024px) {
        .galeri-grid { grid-template-columns: repeat(4, 1fr); }
    }
    @media (max-width: 768px) {
        .galeri-grid { grid-template-columns: repeat(3, 1fr); }
    }
    @media (max-width: 500px) {
        .galeri-grid { grid-template-columns: repeat(2, 1fr); gap: .65rem; }
    }
</style>
@endpush
@section('content')

{{-- ── PAGE HEADER ──────────────────────────────────────── --}}
<div class="galeri-header">
    <div class="galeri-eyebrow">Galeri Visual</div>
    <h1>Galeri Produk</h1>
    <p>Koleksi produk aluminium pilihan Artha Wangsa Sentosa</p>
    <div class="breadcrumb">
        <a href="/">Home</a>
        <span>/</span>
        <span>Galeri</span>
    </div>
</div>

{{-- ── GALERI GRID — 10 slot kosong ────────────────────── --}}
<div class="galeri-main">
    <div class="galeri-grid">

{{-- SLOT 1 --}}
<div class="galeri-slot">
    <img src="{{ asset('storage/galeri/galeri1.jpeg') }}" alt="Produk 1">
</div>
        {{-- SLOT 2 --}}
<div class="galeri-slot">
    <img src="{{ asset('storage/galeri/galeri2.jpeg') }}" alt="Produk 2">
</div>
        {{-- SLOT 3 --}}
<div class="galeri-slot">
    <img src="{{ asset('storage/galeri/galeri3.jpeg') }}" alt="Produk 3">
</div>
        {{-- SLOT 4 --}}
<div class="galeri-slot">
    <img src="{{ asset('storage/galeri/galeri4.jpeg') }}" alt="Produk 4">
</div>
        {{-- SLOT 5 --}}
<div class="galeri-slot">
    <img src="{{ asset('storage/galeri/galeri5.jpeg') }}" alt="Produk 5">
</div>
        {{-- SLOT 6 --}}
<div class="galeri-slot">
    <img src="{{ asset('storage/galeri/galeri6.jpeg') }}" alt="Produk 6">
</div>
        {{-- SLOT 7 --}}
<div class="galeri-slot">
    <img src="{{ asset('storage/galeri/galeri7.jpeg') }}" alt="Produk 7">
</div>
        {{-- SLOT 8 --}}
<div class="galeri-slot">
    <img src="{{ asset('storage/galeri/galeri8.jpeg') }}" alt="Produk 8">
</div>
        {{-- SLOT 9 --}}
<div class="galeri-slot">
    <img src="{{ asset('storage/galeri/galeri9.jpeg') }}" alt="Produk 9">
</div>
        {{-- SLOT 10 --}}
<div class="galeri-slot">
    <img src="{{ asset('storage/galeri/galeri10.jpeg') }}" alt="Produk 10">
</div>
{{-- SLOT 11 --}}
<div class="galeri-slot">
    <img src="{{ asset('storage/galeri/galeri11.jpeg') }}" alt="Produk 10">
</div>
{{-- SLOT 12 --}}
<div class="galeri-slot">
    <img src="{{ asset('storage/galeri/galeri12.jpeg') }}" alt="Produk 10">
</div>
{{-- SLOT 13 --}}
<div class="galeri-slot">
    <img src="{{ asset('storage/galeri/galeri13.jpeg') }}" alt="Produk 10">
</div>
{{-- SLOT 14 --}}
<div class="galeri-slot">
    <img src="{{ asset('storage/galeri/galeri14.jpeg') }}" alt="Produk 10">
</div>
{{-- SLOT 15 --}}
<div class="galeri-slot">
    <img src="{{ asset('storage/galeri/galeri15.jpeg') }}" alt="Produk 10">
</div>
{{-- SLOT 16 --}}
<div class="galeri-slot">
    <img src="{{ asset('storage/galeri/galeri16.jpeg') }}" alt="Produk 10">
</div>
{{-- SLOT 17 --}}
<div class="galeri-slot">
    <img src="{{ asset('storage/galeri/galeri17.jpeg') }}" alt="Produk 10">
</div>
{{-- SLOT 18 --}}
<div class="galeri-slot">
    <img src="{{ asset('storage/galeri/galeri18.jpeg') }}" alt="Produk 10">
</div>
{{-- SLOT 19 --}}
<div class="galeri-slot">
    <img src="{{ asset('storage/galeri/galeri19.jpeg') }}" alt="Produk 10">
</div>
{{-- SLOT 20--}}
<div class="galeri-slot">
    <img src="{{ asset('storage/galeri/galeri20.jpeg') }}" alt="Produk 10">
</div>
    </div>
</div>

@endsection