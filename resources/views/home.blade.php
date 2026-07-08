@extends('layouts.app')
@section('title', 'Artha Wangsa Sentosa – Furniture & Dekorasi Rumah')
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
        --gold       : #C8A84B;
        --gold-h     : #A8882E;
        --dark       : #1C2E14;
        --mid        : #5A6651;
        --border     : #D4E4C0;
    }
    *, *::before, *::after { box-sizing: border-box; }

    /* ── HERO ─────────────────────────────────────────────── */
    .hero {
        background: var(--cream);
        display: grid;
        grid-template-columns: 55fr 45fr;
        min-height: 92vh;
        align-items: stretch;
        overflow: hidden;
        position: relative;
    }
    .hero::before {
        content: '';
        position: absolute;
        left: 4rem; top: 15%; bottom: 15%;
        width: 1px;
        background: linear-gradient(to bottom, transparent, var(--border), transparent);
    }
    .hero-content {
        padding: 6rem 4rem 6rem 6rem;
        display: flex;
        flex-direction: column;
        justify-content: center;
        position: relative;
        z-index: 1;
    }
    .hero-deco-num {
        font-family: 'Playfair Display', serif;
        font-size: 8rem; font-weight: 700;
        color: rgba(62,107,42,.06);
        line-height: 1;
        position: absolute;
        top: 1.5rem; left: 5rem;
        pointer-events: none; user-select: none;
    }
    .hero-eyebrow {
        display: inline-flex; align-items: center; gap: .6rem;
        background: var(--sage-pale);
        color: var(--green-main);
        font-size: .72rem; font-weight: 700;
        letter-spacing: .14em; text-transform: uppercase;
        padding: .4rem 1.1rem .4rem .9rem;
        border-radius: 50px;
        margin-bottom: 2rem;
        border: 1px solid var(--border);
        width: fit-content;
    }
    .hero-eyebrow::before {
        content: '';
        width: 6px; height: 6px;
        border-radius: 50%;
        background: var(--green-light);
        display: block;
    }
    .hero h1 {
        font-family: 'Playfair Display', serif;
        font-size: clamp(2.6rem, 4.5vw, 4rem);
        font-weight: 700; line-height: 1.1;
        margin-bottom: .6rem; color: var(--dark);
        letter-spacing: -.02em;
    }
    .hero h1 em { font-style: italic; color: var(--green-main); font-weight: 700; }
    .hero-rule {
        width: 60px; height: 3px;
        background: linear-gradient(to right, var(--gold), transparent);
        border-radius: 2px; margin: 1.5rem 0;
    }
    .hero-sub {
        color: var(--mid); font-size: 1rem;
        line-height: 1.85; max-width: 420px; margin-bottom: 2.75rem;
    }
    .hero-btns { display: flex; gap: 1rem; flex-wrap: wrap; align-items: center; }
    .hero-visual {
        background: linear-gradient(145deg, var(--green-main) 0%, var(--forest) 55%, #111E0C 100%);
        position: relative; overflow: hidden;
        display: flex; align-items: center; justify-content: center;
    }
    .hero-visual::before {
        content: ''; position: absolute;
        top: -80px; right: -80px;
        width: 380px; height: 380px; border-radius: 50%;
        background: radial-gradient(circle, rgba(142,191,106,.22) 0%, transparent 70%);
    }
    .hero-visual::after {
        content: ''; position: absolute;
        bottom: -60px; left: -60px;
        width: 280px; height: 280px; border-radius: 50%;
        background: radial-gradient(circle, rgba(200,168,75,.12) 0%, transparent 70%);
    }
    .hero-frame {
        position: absolute; inset: 2.5rem;
        border: 1.5px solid rgba(255,255,255,.12);
        border-radius: 16px; pointer-events: none; z-index: 1;
    }
    .hero-frame::before {
        content: ''; position: absolute; inset: 1.2rem;
        border: 1px solid rgba(255,255,255,.06); border-radius: 10px;
    }
    .hero-dots {
        position: absolute; bottom: 3.5rem; right: 3rem;
        display: grid; grid-template-columns: repeat(5,1fr);
        gap: 7px; z-index: 2; opacity: .35;
    }
    .hero-dots span { width: 4px; height: 4px; border-radius: 50%; background: var(--sage); display: block; }
    .hero-badge {
        position: absolute; bottom: 3rem; left: -1.5rem;
        background: var(--ivory); border: 1px solid var(--border);
        border-radius: 14px; padding: 1.1rem 1.5rem;
        box-shadow: 0 12px 36px rgba(0,0,0,.18);
        z-index: 10; min-width: 140px;
    }
    .hero-badge-num {
        font-family: 'Playfair Display', serif;
        font-size: 2rem; font-weight: 700;
        color: var(--green-main); line-height: 1;
    }
    .hero-badge-lbl {
        font-size: .68rem; font-weight: 600;
        letter-spacing: .1em; text-transform: uppercase;
        color: var(--mid); margin-top: .35rem;
    }
    .hero-product-mock {
        position: relative; z-index: 3;
        display: flex; flex-direction: column;
        align-items: center; gap: .75rem;
    }

    /* ── FEATURES STRIP ────────────────────────────────────── */
    .features-strip {
        background: var(--ivory);
        border-top: 1px solid var(--border);
        border-bottom: 1px solid var(--border);
    }
    .features-inner {
        max-width: 1280px; margin: 0 auto; padding: 0 2rem;
        display: grid; grid-template-columns: repeat(3,1fr);
    }
    .feature-card {
        padding: 2.25rem 2rem 2.25rem 1.75rem;
        display: flex; align-items: flex-start; gap: 1.25rem;
        border-left: 3px solid transparent;
        transition: border-color .25s, background .25s;
        position: relative;
    }
    .feature-card:not(:last-child)::after {
        content: ''; position: absolute;
        right: 0; top: 20%; bottom: 20%;
        width: 1px; background: var(--border);
    }
    .feature-card:hover { border-left-color: var(--green-main); background: var(--sage-pale); }
    .feature-icon {
        width: 50px; height: 50px;
        background: var(--sage-pale); border: 1.5px solid var(--sage);
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0; transition: background .25s, border-color .25s;
    }
    .feature-card:hover .feature-icon { background: var(--sage); border-color: var(--green-light); }
    .feature-card h3 { font-family: 'Playfair Display', serif; font-size: 1rem; font-weight: 600; margin-bottom: .3rem; color: var(--dark); }
    .feature-card p { font-size: .84rem; color: var(--mid); margin-bottom: .65rem; line-height: 1.65; }
    .feature-link { font-size: .8rem; font-weight: 700; color: var(--green-main); text-decoration: none; display: inline-flex; align-items: center; gap: .3rem; }
    .feature-link:hover { color: var(--forest); }
    .feature-link::after { content: '→'; }

    /* ══════════════════════════════════════════════════════════
       KEUNGGULAN — TERANG, bukan gelap
       Latar: putih bersih dengan aksen garis hijau & gold tipis
       Kartu: putih dengan border, icon hijau, hover terangkat
    ══════════════════════════════════════════════════════════ */
    .keunggulan-section {
        background: var(--ivory);
        padding: 6rem 2rem;
        position: relative;
        overflow: hidden;
        border-top: 1px solid var(--border);
        border-bottom: 1px solid var(--border);
    }
    /* Dekorasi sudut — sangat tipis, tidak dominan */
    .keunggulan-section::before {
        content: '';
        position: absolute;
        top: 0; right: 0;
        width: 420px; height: 420px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(197,219,168,.25) 0%, transparent 65%);
        pointer-events: none;
    }
    .keunggulan-section::after {
        content: '';
        position: absolute;
        bottom: -80px; left: -40px;
        width: 300px; height: 300px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(200,168,75,.06) 0%, transparent 65%);
        pointer-events: none;
    }
    .keunggulan-inner {
        max-width: 1280px; margin: 0 auto;
        position: relative; z-index: 1;
    }
    /* Header 2-kolom: judul kiri, deskripsi kanan */
    .keunggulan-header {
        display: grid;
        grid-template-columns: 1fr auto;
        align-items: end;
        gap: 3rem;
        margin-bottom: 3rem;
        padding-bottom: 2rem;
        border-bottom: 1.5px solid var(--border);
    }
    .k-eyebrow {
        display: inline-flex; align-items: center; gap: .5rem;
        font-size: .68rem; font-weight: 700;
        letter-spacing: .2em; text-transform: uppercase;
        color: var(--green-mid); margin-bottom: .65rem;
    }
    .k-eyebrow::before {
        content: '';
        width: 20px; height: 1.5px;
        background: var(--green-mid); border-radius: 2px; display: block;
    }
    .keunggulan-header h2 {
        font-family: 'Playfair Display', serif;
        font-size: clamp(2rem, 3.5vw, 2.8rem);
        font-weight: 700; color: var(--dark); line-height: 1.1;
        letter-spacing: -.02em;
    }
    .keunggulan-header-right {
        text-align: right; padding-bottom: .3rem;
    }
    .keunggulan-header-right p {
        font-size: .85rem; color: var(--mid);
        line-height: 1.7; max-width: 200px; margin-left: auto;
    }
    .ku-header-rule {
        width: 36px; height: 2.5px;
        background: linear-gradient(to right, var(--gold), transparent);
        border-radius: 2px; margin: .75rem 0 0 auto;
    }

    /* Grid kartu — terang & bersih */
    .keunggulan-grid {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 1.1rem;
    }
    .k-card {
        background: var(--cream);
        border: 1.5px solid var(--border);
        border-radius: 14px;
        padding: 2rem 1.25rem 1.75rem;
        text-align: center;
        transition: background .25s, transform .3s, border-color .3s, box-shadow .3s;
        position: relative;
        overflow: hidden;
    }
    /* Garis bawah gradient on-hover */
    .k-card::after {
        content: '';
        position: absolute;
        bottom: 0; left: 0; right: 0;
        height: 2.5px;
        background: linear-gradient(to right, var(--green-main), var(--gold));
        transform: scaleX(0);
        transform-origin: left;
        transition: transform .35s cubic-bezier(.4,0,.2,1);
    }
    .k-card:hover {
        background: var(--ivory);
        transform: translateY(-8px);
        border-color: var(--sage);
        box-shadow: 0 12px 32px rgba(30,60,20,.1);
    }
    .k-card:hover::after { transform: scaleX(1); }

    /* Nomor urut */
    .k-num {
        position: absolute; top: .9rem; right: 1rem;
        font-size: .58rem; font-weight: 700;
        letter-spacing: .06em;
        color: var(--border); font-family: 'Inter', sans-serif;
    }
    .k-card:hover .k-num { color: var(--sage); }

    /* Icon ring — terang */
    .k-icon {
        width: 64px; height: 64px;
        margin: 0 auto 1.15rem;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        position: relative;
        transition: transform .3s;
    }
    .k-icon::before {
        content: ''; position: absolute; inset: 0;
        border-radius: 50%;
        border: 1.5px solid var(--border);
        transition: border-color .3s;
    }
    .k-icon::after {
        content: ''; position: absolute; inset: 7px;
        border-radius: 50%;
        background: var(--sage-pale);
        transition: background .3s;
    }
    .k-card:hover .k-icon { transform: scale(1.08); }
    .k-card:hover .k-icon::before { border-color: var(--green-light); }
    .k-card:hover .k-icon::after { background: var(--sage); }
    .k-icon svg {
        width: 24px; height: 24px;
        stroke: var(--green-main);
        position: relative; z-index: 1;
    }
    .k-card h3 {
        font-family: 'Playfair Display', serif;
        font-size: .9rem; font-weight: 600;
        color: var(--dark); margin-bottom: .45rem;
    }
    .k-card p { font-size: .77rem; color: var(--mid); line-height: 1.65; }

    /* Badge gold muncul saat hover */
    .k-badge {
        display: inline-flex; align-items: center; gap: .25rem;
        margin-top: .85rem;
        background: rgba(200,168,75,.1);
        border: 1px solid rgba(200,168,75,.3);
        border-radius: 50px;
        padding: .2rem .65rem;
        font-size: .62rem; font-weight: 700;
        color: var(--gold-h);
        letter-spacing: .06em; text-transform: uppercase;
        opacity: 0; transform: translateY(4px);
        transition: opacity .3s, transform .3s;
    }
    .k-card:hover .k-badge { opacity: 1; transform: translateY(0); }

    /* ── SECTION HEADER helpers ────────────────────────────── */
    .section-header { text-align: center; margin-bottom: 3rem; }
    .section-eyebrow {
        display: block; font-size: .7rem; font-weight: 700;
        letter-spacing: .18em; text-transform: uppercase;
        color: var(--green-mid); margin-bottom: .6rem;
    }
    .section-header h2 {
        font-family: 'Playfair Display', serif;
        font-size: clamp(1.75rem, 3vw, 2.4rem);
        font-weight: 700; margin-bottom: .5rem; color: var(--dark);
    }
    .section-header p { color: var(--mid); max-width: 480px; margin: 0 auto; font-size: .95rem; }

    /* ── COLLECTIONS ───────────────────────────────────────── */
    .collections-section {
        padding: 7rem 2rem;
        background: var(--cream);
        position: relative; overflow: hidden;
    }
    /* Top decorative line */
    .collections-section::before {
        content: '';
        position: absolute; top: 0; left: 50%; transform: translateX(-50%);
        width: 120px; height: 3px;
        background: linear-gradient(to right, transparent, var(--gold), transparent);
        border-radius: 2px;
    }
    /* Subtle bg circle */
    .collections-section::after {
        content: '';
        position: absolute; bottom: -80px; right: -60px;
        width: 380px; height: 380px; border-radius: 50%;
        background: radial-gradient(circle, rgba(197,219,168,.18) 0%, transparent 65%);
        pointer-events: none;
    }
    .collections-inner {
        max-width: 1060px; margin: 0 auto;
        position: relative; z-index: 1;
    }
    /* Header */
    .collections-header {
        text-align: center; margin-bottom: 3.5rem;
    }
    .collections-eyebrow {
        display: inline-flex; align-items: center; gap: .6rem;
        font-size: .65rem; font-weight: 700;
        letter-spacing: .22em; text-transform: uppercase;
        color: var(--green-mid); margin-bottom: .6rem;
    }
    .collections-eyebrow::before, .collections-eyebrow::after {
        content: ''; width: 20px; height: 1px;
        background: var(--green-mid); display: block;
    }
    .collections-header h2 {
        font-family: 'Playfair Display', serif;
        font-size: clamp(2rem, 3.5vw, 2.75rem);
        font-weight: 700; color: var(--dark);
        letter-spacing: -.02em; margin: 0 0 .5rem; line-height: 1.1;
    }
    .collections-header h2 em { font-style: italic; color: var(--green-main); }
    .collections-header p { color: var(--mid); font-size: .9rem; line-height: 1.65; }
    /* 3-col centered grid */
    .collections-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1.6rem;
    }
    .collection-card {
        border-radius: 16px; overflow: hidden;
        text-decoration: none; color: inherit;
        background: #fff;
        border: 1.5px solid var(--border);
        box-shadow: 0 4px 18px rgba(62,107,42,.06);
        transition: transform .3s, box-shadow .3s, border-color .3s;
        display: flex; flex-direction: column;
        position: relative;
    }
    .collection-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 24px 56px rgba(62,107,42,.14);
        border-color: var(--green-light);
    }
    /* Image */
    .collection-img {
        height: 260px; overflow: hidden; position: relative;
        background: var(--sage-pale);
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }
    .collection-img img { width: 100%; height: 100%; object-fit: cover; transition: transform .6s ease; }
    .collection-card:hover .collection-img img { transform: scale(1.08); }
    .collection-img svg { width: 44px; height: 44px; color: var(--sage); }
    /* Dark overlay on hover */
    .collection-img::after {
        content: ''; position: absolute; inset: 0;
        background: linear-gradient(to top, rgba(20,50,12,.5) 0%, transparent 55%);
        opacity: 0; transition: opacity .35s;
    }
    .collection-card:hover .collection-img::after { opacity: 1; }
    /* Badge */
    .collection-badge {
        position: absolute; top: .9rem; left: .9rem;
        background: rgba(255,255,255,.93); backdrop-filter: blur(8px);
        border-radius: 50px; padding: .28rem .85rem;
        font-size: .6rem; font-weight: 800;
        letter-spacing: .12em; text-transform: uppercase;
        color: var(--green-main); border: 1px solid rgba(197,219,168,.5);
        z-index: 2;
    }
    /* Info + tombol */
    .collection-info {
        padding: 1.2rem 1.35rem 1.35rem;
        display: flex; flex-direction: column; gap: .85rem;
        flex: 1;
    }
    .collection-info h3 {
        font-family: 'Playfair Display', serif;
        font-size: 1.05rem; font-weight: 700;
        color: var(--dark); margin: 0; line-height: 1.2;
    }
    /* Tombol Lihat Detail */
    .collection-btn-detail {
        display: inline-flex; align-items: center; justify-content: center; gap: .4rem;
        background: var(--sage-pale);
        border: 1.5px solid var(--border);
        color: var(--green-main);
        font-size: .78rem; font-weight: 700;
        padding: .55rem 1rem; border-radius: 50px;
        text-decoration: none; align-self: flex-start;
        transition: background .2s, border-color .2s, color .2s, transform .2s;
    }
    .collection-btn-detail svg { width: 14px; height: 14px; stroke: currentColor; transition: transform .2s; }
    .collection-card:hover .collection-btn-detail {
        background: var(--green-main);
        border-color: var(--green-main);
        color: #fff;
        transform: translateX(3px);
    }
    .collection-card:hover .collection-btn-detail svg { transform: translateX(3px); }

    /* ── ARRIVALS ──────────────────────────────────────────── */
    .arrivals-section {
        background: #0D1A08;
        padding: 7rem 2rem;
        position: relative;
        overflow: hidden;
    }
    /* Decorative circles */
    .arrivals-section::before {
        content: '';
        position: absolute;
        top: -120px; left: -80px;
        width: 500px; height: 500px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(62,107,42,.35) 0%, transparent 65%);
        pointer-events: none;
    }
    .arrivals-section::after {
        content: '';
        position: absolute;
        bottom: -100px; right: -60px;
        width: 420px; height: 420px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(200,168,75,.1) 0%, transparent 65%);
        pointer-events: none;
    }
    /* Horizontal ticker tape line */
    .arrivals-ticker {
        position: absolute;
        top: 50%; left: 0; right: 0;
        transform: translateY(-50%);
        white-space: nowrap;
        overflow: hidden;
        pointer-events: none;
        opacity: .04;
        z-index: 0;
    }
    .arrivals-ticker span {
        display: inline-block;
        font-family: 'Playfair Display', serif;
        font-size: 7rem;
        font-weight: 700;
        letter-spacing: -.02em;
        color: #fff;
        animation: ticker 18s linear infinite;
    }
    @keyframes ticker {
        0%   { transform: translateX(0); }
        100% { transform: translateX(-50%); }
    }
    .arrivals-inner {
        max-width: 1280px; margin: 0 auto;
        display: grid; grid-template-columns: 1fr 1fr;
        gap: 6rem; align-items: center;
        position: relative; z-index: 1;
    }
    /* ─ LEFT COPY ─ */
    .arrivals-copy { display: flex; flex-direction: column; gap: 0; }
    .arrivals-tag {
        display: inline-flex; align-items: center; gap: .5rem;
        background: rgba(200,168,75,.12);
        border: 1px solid rgba(200,168,75,.3);
        border-radius: 50px;
        padding: .3rem 1rem;
        font-size: .65rem; font-weight: 700;
        letter-spacing: .2em; text-transform: uppercase;
        color: var(--gold);
        margin-bottom: 1.5rem;
        width: fit-content;
    }
    .arrivals-tag::before {
        content: '';
        width: 6px; height: 6px;
        border-radius: 50%;
        background: var(--gold);
        animation: pulse-gold 2s ease-in-out infinite;
    }
    @keyframes pulse-gold {
        0%, 100% { opacity: 1; transform: scale(1); }
        50%       { opacity: .4; transform: scale(.7); }
    }
    .arrivals-headline {
        font-family: 'Playfair Display', serif;
        font-size: clamp(2.4rem, 4vw, 3.6rem);
        font-weight: 700;
        line-height: 1.05;
        color: #fff;
        letter-spacing: -.03em;
        margin: 0 0 .5rem;
    }
    .arrivals-headline em {
        font-style: italic;
        color: var(--gold);
        display: block;
    }
    .arrivals-divider {
        display: flex; align-items: center; gap: 1rem;
        margin: 1.75rem 0;
    }
    .arrivals-divider-line {
        height: 1px;
        flex: 1;
        background: linear-gradient(to right, var(--gold), transparent);
    }
    .arrivals-divider-icon {
        width: 28px; height: 28px;
        border: 1px solid rgba(200,168,75,.4);
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }
    .arrivals-divider-icon svg { width: 12px; height: 12px; stroke: var(--gold); }
    .arrivals-desc {
        color: rgba(255,255,255,.6);
        font-size: .95rem;
        line-height: 1.85;
        margin: 0 0 1.5rem;
        max-width: 360px;
    }
    /* Stats row */
    .arrivals-stats {
        display: flex; gap: 2rem;
        margin-bottom: 2.25rem;
        padding: 1.25rem 0;
        border-top: 1px solid rgba(255,255,255,.08);
        border-bottom: 1px solid rgba(255,255,255,.08);
    }
    .arrivals-stat { text-align: left; }
    .arrivals-stat-num {
        font-family: 'Playfair Display', serif;
        font-size: 1.6rem; font-weight: 700;
        color: var(--gold); line-height: 1;
    }
    .arrivals-stat-lbl {
        font-size: .65rem; font-weight: 600;
        letter-spacing: .1em; text-transform: uppercase;
        color: rgba(255,255,255,.4);
        margin-top: .25rem;
    }
    /* CTA row */
    .arrivals-cta-row { display: flex; gap: 1rem; align-items: center; flex-wrap: wrap; }
    .btn-wa {
        display: inline-flex; align-items: center; gap: .5rem;
        background: #25D366; color: #fff;
        padding: .85rem 1.75rem; border-radius: 50px;
        font-weight: 700; font-size: .875rem; text-decoration: none;
        transition: all .2s; box-shadow: 0 4px 20px rgba(37,211,102,.3);
    }
    .btn-wa:hover { background: #1ebe5d; transform: translateY(-2px); box-shadow: 0 8px 28px rgba(37,211,102,.4); }
    .arrivals-link {
        font-size: .8rem; font-weight: 700;
        color: rgba(255,255,255,.5);
        text-decoration: none;
        letter-spacing: .06em;
        display: inline-flex; align-items: center; gap: .35rem;
        transition: color .2s;
    }
    .arrivals-link:hover { color: var(--gold); }
    .arrivals-link::after { content: '→'; }
    /* ─ RIGHT VIDEO ─ */
    .arrivals-video-wrap {
        display: flex;
        justify-content: center;
        align-items: center;
        position: relative;
    }
    /* decorative ring behind video */
    .arrivals-video-wrap::before {
        content: '';
        position: absolute;
        inset: -18px;
        border-radius: 48px;
        border: 1px solid rgba(200,168,75,.18);
        pointer-events: none;
    }
    .arrivals-video-wrap::after {
        content: '';
        position: absolute;
        inset: -36px;
        border-radius: 58px;
        border: 1px dashed rgba(197,219,168,.08);
        pointer-events: none;
    }
    .arrivals-video-wrap video {
        width: 280px;
        border-radius: 36px;
        display: block;
        box-shadow: 0 32px 80px rgba(0,0,0,.6), 0 0 0 1px rgba(197,219,168,.15);
        position: relative;
        z-index: 1;
    }

    /* ── ABOUT ─────────────────────────────────────────────── */
    .about-section { background: var(--cream); padding: 7rem 2rem; }
    .about-inner {
        max-width: 1280px; margin: 0 auto;
        display: grid; grid-template-columns: 1fr 1fr;
        gap: 6rem; align-items: center;
    }
    .about-visual { position: relative; }
    .about-visual::before {
        content: ''; position: absolute;
        top: -1rem; left: -1rem; right: 2rem; bottom: 2rem;
        border: 2px solid var(--sage); border-radius: 18px; z-index: 0;
    }
    .about-main-img {
        position: relative; z-index: 1; border-radius: 14px; overflow: hidden;
        background: linear-gradient(145deg, var(--sage-pale) 0%, var(--sage) 100%);
        height: 480px; display: flex; align-items: center; justify-content: center;
        box-shadow: 0 16px 48px rgba(30,60,20,.14);
    }
    .about-main-img img { width: 100%; height: 100%; object-fit: cover; }
.about-float-card {
    position: absolute; bottom: -1.5rem; right: -1.5rem;
    background: var(--forest); border-radius: 14px;
    padding: 1rem 1.25rem;
    box-shadow: 0 12px 32px rgba(0,0,0,.22);
    z-index: 3; min-width: 150px;
    display: flex; align-items: center; justify-content: center;
    background: var(--forest); border-radius: 14px;
        padding: 1.25rem 1.5rem;
        box-shadow: 0 12px 32px rgba(0,0,0,.22);
        z-index: 3; min-width: 150px;
    }
    .about-float-card img {
    width: 90px; height: auto; display: block;
}
    .about-float-card .fc-num { font-family: 'Playfair Display', serif; font-size: 2rem; font-weight: 700; color: var(--gold); line-height: 1; }
    .about-float-card .fc-lbl { font-size: .65rem; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; color: rgba(255,255,255,.65); margin-top: .3rem; }
    .about-float-card-2 {
        position: absolute; top: -1.25rem; right: -1.25rem;
        background: var(--ivory); border: 1.5px solid var(--border);
        border-radius: 12px; padding: .9rem 1.1rem;
        box-shadow: 0 6px 20px rgba(30,60,20,.1);
        z-index: 3; display: flex; align-items: center; gap: .65rem;
    }
    .about-float-card-2 .fc2-icon { width: 36px; height: 36px; background: var(--sage-pale); border-radius: 8px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
    .about-float-card-2 .fc2-icon svg { width: 18px; height: 18px; stroke: var(--green-main); }
    .about-float-card-2 .fc2-text .fc2-val { font-family: 'Playfair Display', serif; font-size: 1rem; font-weight: 700; color: var(--dark); line-height: 1; }
    .about-float-card-2 .fc2-text .fc2-lbl { font-size: .65rem; color: var(--mid); font-weight: 600; letter-spacing: .06em; text-transform: uppercase; margin-top: .2rem; }
    .about-content .section-eyebrow { text-align: left; }
    .about-content h2 { font-family: 'Playfair Display', serif; font-size: clamp(1.85rem, 2.8vw, 2.4rem); font-weight: 700; line-height: 1.18; color: var(--dark); margin-bottom: 1.25rem; }
    .about-content .about-lead { font-size: 1rem; color: var(--mid); line-height: 1.85; margin-bottom: 1rem; }
    .about-content .about-body { font-size: .9rem; color: var(--mid); line-height: 1.8; margin-bottom: 1.75rem; }
    .about-quote { border-left: 3px solid var(--green-light); padding: .75rem 1.25rem; margin-bottom: 2rem; background: var(--sage-pale); border-radius: 0 10px 10px 0; }
    .about-quote p { font-family: 'Playfair Display', serif; font-style: italic; font-size: .95rem; color: var(--forest); line-height: 1.7; margin: 0; }
    .about-services { display: flex; flex-wrap: wrap; gap: .6rem; margin-bottom: 2rem; }
    .about-service-pill { display: inline-flex; align-items: center; gap: .4rem; background: var(--ivory); border: 1.5px solid var(--border); border-radius: 50px; padding: .45rem 1rem; font-size: .8rem; font-weight: 600; color: var(--dark); transition: border-color .2s, background .2s; }
    .about-service-pill:hover { border-color: var(--green-light); background: var(--sage-pale); }
    .about-service-pill svg { width: 14px; height: 14px; stroke: var(--green-main); }
    /* ── BUTTONS ───────────────────────────────────────────── */
    .btn { display: inline-flex; align-items: center; gap: .4rem; padding: .8rem 1.85rem; border-radius: 50px; font-family: 'Inter', sans-serif; font-size: .875rem; font-weight: 700; text-decoration: none; cursor: pointer; border: 2px solid transparent; transition: all .22s; }
    .btn-primary { background: var(--green-main); color: #fff; border-color: var(--green-main); }
    .btn-primary:hover { background: var(--forest); border-color: var(--forest); transform: translateY(-2px); box-shadow: 0 8px 24px rgba(62,107,42,.3); }
    .btn-outline { background: transparent; color: var(--green-main); border-color: var(--green-main); }
    .btn-outline:hover { background: var(--green-main); color: #fff; }

    /* ── RESPONSIVE ─────────────────────────────────────────── */
    @media (max-width: 1100px) {
        .hero { grid-template-columns: 1fr 1fr; }
        .hero-content { padding: 4rem 2.5rem; }
        .keunggulan-grid { grid-template-columns: repeat(3,1fr); }
    }
    @media (max-width: 992px) {
        .hero { grid-template-columns: 1fr; min-height: auto; }
        .hero-visual { height: 55vw; }
        .hero-content { padding: 3.5rem 2rem 2rem; }
        .hero::before { display: none; }
        .hero-deco-num { display: none; }
        .features-inner { grid-template-columns: 1fr; }
        .feature-card:not(:last-child)::after { display: none; }
        .feature-card { border-left: none; border-top: 1px solid var(--border); padding: 1.5rem; }
        .feature-card:hover { border-left: none; border-top: 3px solid var(--green-main); }
        .collections-grid { grid-template-columns: repeat(2,1fr); }
        .collection-img { height: 200px; }
        .arrivals-inner { grid-template-columns: 1fr; gap: 3rem; }
        .arrivals-video-wrap::before, .arrivals-video-wrap::after { display: none; }
        .arrivals-video-wrap video { width: 220px; }
        .arrivals-video-wrap { order: -1; }
        .arrivals-stats { gap: 1.25rem; }
        .about-inner { grid-template-columns: 1fr; gap: 3rem; }
        .about-main-img { height: 300px; }
        .about-float-card { right: -.25rem; bottom: -.25rem; }
        .about-float-card-2 { top: -.75rem; right: -.75rem; }
        .keunggulan-grid { grid-template-columns: repeat(2,1fr); }
        .keunggulan-header { grid-template-columns: 1fr; gap: 1rem; }
        .keunggulan-header-right { text-align: left; }
        .ku-header-rule { margin-left: 0; }
    }
    @media (max-width: 600px) {
        .arrivals-grid { grid-template-columns: 1fr 1fr; }
        .collections-grid { grid-template-columns: 1fr; }
        .hero-badge { left: .75rem; }
    }
</style>
@endpush
@section('content')

{{-- ════════════════════════ HERO ════════════════════════ --}}
<section class="hero">
    <div class="hero-content">
        <div class="hero-deco-num" aria-hidden="true">AWS</div>
        <span class="hero-eyebrow">Furniture &amp; Dekorasi Premium</span>
        <h1>Desain Ruang <em>Impian</em> Anda</h1>
        <div class="hero-rule"></div>
        <p class="hero-sub">Hadirkan keindahan dan kenyamanan ke setiap sudut rumah Anda dengan koleksi pilihan kami.</p>
        <div class="hero-btns">
            <a href="/produk" class="btn btn-primary">Jelajahi Koleksi</a>
        </div>
    </div>
    <div class="hero-visual">
        <div class="hero-frame" aria-hidden="true"></div>
        <div class="hero-dots" aria-hidden="true">
            @for($i=0;$i<25;$i++)<span></span>@endfor
        </div>
<img src="{{ asset('storage/pintu1.jpeg') }}" alt="Artha Wangsa Sentosa">
    </div>
</section>

{{-- ════════════════ FEATURES STRIP ════════════════════════ --}}
<div class="features-strip">
    <div class="features-inner">
        <div class="feature-card">
            <div class="feature-icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#3E6B2A" stroke-width="1.8">
                    <path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
                    <polyline points="9 22 9 12 15 12 15 22"/>
                </svg>
            </div>
            <div>
                <h3>Furniture Modern</h3>
                <p>Pintu, Jendela, dan Kusen dengan desain kontemporer elegan dan fungsional.</p>
            </div>
        </div>
        <div class="feature-card">
            <div class="feature-icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#3E6B2A" stroke-width="1.8">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="M8 14s1.5 2 4 2 4-2 4-2"/>
                    <line x1="9" y1="9" x2="9.01" y2="9"/>
                    <line x1="15" y1="9" x2="15.01" y2="9"/>
                </svg>
            </div>
            <div>
                <h3>Layanan Pemasangan Alumunium</h3>
                <p>Pemasangan pintu, jendela, dan kusen alumunium dengan kualitas terbaik.</p>
            </div>
        </div>
        <div class="feature-card">
            <div class="feature-icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#3E6B2A" stroke-width="1.8">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                </svg>
            </div>
            <div>
                <h3>Kualitas Terjamin</h3>
                <p>Setiap produk dipilih dengan teliti untuk kualitas dan daya tahan terbaik.</p>
            </div>
        </div>
    </div>
</div>

{{-- ════════════════════ KEUNGGULAN ════════════════════════ --}}
<section class="keunggulan-section">
    <div class="keunggulan-inner">

        <div class="keunggulan-header">
            <div>
                <span class="k-eyebrow">Mengapa Memilih Kami</span>
                <h2>Keunggulan<br>Produk Kami</h2>
            </div>
            <div class="keunggulan-header-right">
                <p>Standar kualitas tinggi untuk setiap produk yang kami hadirkan.</p>
                <div class="ku-header-rule"></div>
            </div>
        </div>

        <div class="keunggulan-grid">
            <div class="k-card">
                <span class="k-num">01</span>
                <div class="k-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.6" stroke-linecap="round">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                        <path d="M9 12l2 2 4-4" stroke-linejoin="round"/>
                    </svg>
                </div>
                <h3>Fire Resistance</h3>
                <p>Material tahan api yang melindungi rumah Anda dari risiko kebakaran.</p>
                <span class="k-badge">★ Unggulan</span>
            </div>
            <div class="k-card">
                <span class="k-num">02</span>
                <div class="k-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.6" stroke-linecap="round">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2z"/>
                        <path d="M9 12l2 2 4-4" stroke-linejoin="round"/>
                    </svg>
                </div>
                <h3>Durable</h3>
                <p>Konstruksi kokoh dan tahan lama untuk penggunaan jangka panjang.</p>
                <span class="k-badge">★ Unggulan</span>
            </div>
            <div class="k-card">
                <span class="k-num">03</span>
                <div class="k-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.6" stroke-linecap="round">
                        <circle cx="12" cy="12" r="3"/>
                        <path d="M12 2v2M12 20v2M2 12h2M20 12h2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"/>
                    </svg>
                </div>
                <h3>Low Maintenance</h3>
                <p>Mudah dirawat tanpa memerlukan perawatan khusus.</p>
                <span class="k-badge">★ Unggulan</span>
            </div>
            <div class="k-card">
                <span class="k-num">04</span>
                <div class="k-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>
                    </svg>
                </div>
                <h3>Easy Installation</h3>
                <p>Pemasangan cepat oleh tim profesional berpengalaman.</p>
                <span class="k-badge">★ Unggulan</span>
            </div>
            <div class="k-card">
                <span class="k-num">05</span>
                <div class="k-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                    </svg>
                </div>
                <h3>Robust</h3>
                <p>Struktur kuat dan tangguh menahan beban serta cuaca ekstrem.</p>
                <span class="k-badge">★ Unggulan</span>
            </div>
        </div>
    </div>
</section>

{{-- ════════════════════ COLLECTIONS ═══════════════════════ --}}
<section class="collections-section">
    <div class="collections-inner">
        <div class="collections-header">
            <div class="collections-eyebrow">Kategori Kami</div>
            <h2>Koleksi <em>Unggulan</em></h2>
            <p>Temukan inspirasi dekorasi rumah dari berbagai kategori pilihan kami</p>
        </div>
        <div class="collections-grid">
            @forelse($produk->take(3) as $item)
            <a href="/produk/{{ $item->id_produk }}" class="collection-card">
                <div class="collection-img">
                    <span class="collection-badge">Koleksi</span>
                    @if($item->gambar_produk)
                        <img src="{{ asset('storage/'.$item->gambar_produk) }}" alt="{{ $item->nama_produk }}">
                    @else
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                    @endif
                </div>
                <div class="collection-info">
                    <h3>{{ $item->nama_produk }}</h3>
                    <span class="collection-btn-detail">
                        Lihat Detail
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </span>
                </div>
            </a>
            @empty
            @foreach(['Pintu Aluminium','Jendela Aluminium','Kusen Aluminium'] as $label)
            <a href="/produk" class="collection-card">
                <div class="collection-img">
                    <span class="collection-badge">Koleksi</span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                </div>
                <div class="collection-info">
                    <h3>{{ $label }}</h3>
                    <span class="collection-btn-detail">
                        Lihat Detail
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </span>
                </div>
            </a>
            @endforeach
            @endforelse
        </div>
        <div style="text-align:center;margin-top:2.75rem;">
            <a href="/galeri" class="btn btn-outline">Lihat Semua Produk →</a>
        </div>
    </div>
</section>

{{-- ════════════════════ ARRIVALS ══════════════════════════ --}}
<section class="arrivals-section">
    {{-- Background watermark ticker --}}
    <div class="arrivals-ticker" aria-hidden="true">
        <span>PRODUK BARU &nbsp;·&nbsp; ALUMINIUM &nbsp;·&nbsp; ARTHA WANGSA &nbsp;·&nbsp; PRODUK BARU &nbsp;·&nbsp; ALUMINIUM &nbsp;·&nbsp; ARTHA WANGSA &nbsp;·&nbsp; PRODUK BARU &nbsp;·&nbsp; ALUMINIUM &nbsp;·&nbsp; ARTHA WANGSA &nbsp;·&nbsp; </span>
    </div>

    <div class="arrivals-inner">
        {{-- LEFT: Copy --}}
        <div class="arrivals-copy">
            <span class="arrivals-tag">
                Koleksi Terbaru
            </span>

            <h2 class="arrivals-headline">
                Hadir untuk
                <em>Rumah Anda</em>
            </h2>

            <div class="arrivals-divider">
                <div class="arrivals-divider-line"></div>
                <div class="arrivals-divider-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    </svg>
                </div>
                <div class="arrivals-divider-line" style="background:linear-gradient(to left,var(--gold),transparent);"></div>
            </div>

            <p class="arrivals-desc">
                Pintu, jendela, dan kusen aluminium berkualitas tinggi — diproduksi dan dipasang langsung oleh tim profesional kami untuk hunian impian Anda.
            </p>

        </div>

        {{-- RIGHT: Video --}}
        <div class="arrivals-video-wrap">
            <video autoplay muted loop playsinline>
                <source src="{{ asset('storage/video-produk.mp4') }}" type="video/mp4">
            </video>
        </div>
    </div>
</section>

{{-- ════════════════════ ABOUT ═════════════════════════════ --}}
<section class="about-section" id="about">
    <div class="about-inner">
        <div class="about-visual">
            <div class="about-main-img">
<img src="{{ asset('storage/foto-tentang-kami.png') }}" alt="Artha Wangsa Sentosa">
        </div>
            <div class="about-float-card-2">
                <div class="fc2-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                        <path d="M9 12l2 2 4-4" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <div class="fc2-text">
                    <div class="fc2-val">Terpercaya</div>
                    <div class="fc2-lbl">Sejak Berdiri</div>
                </div>
            </div>
        </div>
        <div class="about-content">
            <span class="section-eyebrow">Tentang Kami</span>
            <h2>Kami Hadir untuk Mewujudkan Ruang yang Anda Impikan</h2>
            <p class="about-lead">Artha Wangsa Sentosa adalah perusahaan yang bergerak di bidang produksi, penjualan, dan pemasangan produk aluminium — mulai dari pintu, jendela, hingga kusen — untuk hunian dan komersial di seluruh Indonesia.</p>
            <p class="about-body">Kami percaya bahwa rumah bukan sekadar tempat tinggal, tapi cerminan dari siapa Anda. Itulah mengapa setiap produk yang kami buat dan pasang selalu mengutamakan kualitas, ketahanan, dan estetika yang bisa Anda rasakan langsung.</p>
            <div class="about-quote">
                <p>"Dari produksi hingga pemasangan, kami tangani semuanya — agar Anda tak perlu khawatir soal apapun."</p>
            </div>
            <div class="about-services">
                <span class="about-service-pill"><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>Produksi Aluminium</span>
                <span class="about-service-pill"><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>Penjualan Langsung</span>
                <span class="about-service-pill"><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>Jasa Pemasangan</span>
                <span class="about-service-pill"><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>Konsultasi Gratis</span>
            </div>
        </div>
    </div>
</section>

@endsection