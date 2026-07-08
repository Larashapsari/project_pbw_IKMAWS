<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name', 'Artha Wangsa Sentosa'))</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,400&family=DM+Sans:wght@300;400;500;600&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        /*
         * ═══════════════════════════════════════════════
         *  GLOBAL CSS VARIABLES — Palet Hijau Olive AWS
         * ═══════════════════════════════════════════════
         * --olive-deep  : #2C3A1E   bg footer utama
         * --olive-mid   : #3D5226   bg strip / hover
         * --olive-dark  : #243318   elemen gelap
         * --lime        : #A8C85A   aksen utama (olive-lime)
         * --lime-soft   : rgba(168,200,90,.12) fill transparan
         * --text-light  : #E8EDDA   teks utama di bg gelap
         * --text-muted  : rgba(210,225,170,.5) teks sekunder
         */

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --forest      : #2A4A1E;
            --green-main  : #3E6B2A;
            --green-mid   : #5E8F3E;
            --green-light : #8EBF6A;
            --sage        : #C5DBA8;
            --sage-pale   : #E8F3DA;
            --cream       : #F5F7F0;
            --ivory       : #FDFDF8;
            --gold        : #C8A84B;
            --gold-h      : #A8882E;
            --dark        : #1C2E14;
            --mid         : #5A6651;
            --border      : #D4E4C0;
            --radius      : 10px;
            --radius-sm   : 8px;
            --shadow      : 0 2px 12px rgba(30,60,20,.08);
            --shadow-md   : 0 10px 32px rgba(30,60,20,.14);

            --white       : var(--ivory);
            --charcoal    : var(--dark);
            --walnut      : var(--green-main);
            --copper      : var(--green-main);
            --copper-h    : var(--forest);
            --sand        : var(--border);
            --light       : var(--sage);
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'Inter', sans-serif;
            font-size: 16px;
            color: var(--dark);
            background: var(--cream);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }

        img { max-width: 100%; display: block; }
        a { color: inherit; }

        /* ── NAVBAR ────────────────────────────────────── */
        .navbar {
            position: sticky;
            top: 0;
            z-index: 100;
            background: var(--ivory);
            border-bottom: 1.5px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 2.5rem;
            height: 70px;
            box-shadow: 0 1px 8px rgba(30,60,20,.06);
        }
        .navbar-brand {
            display: flex;
            align-items: center;
            gap: .75rem;
            text-decoration: none;
        }
        .navbar-brand .logo-icon {
            width: 36px;
            height: 36px;
            background: var(--green-main);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .navbar-brand .logo-icon svg { width: 20px; height: 20px; color: #fff; }
        .navbar-brand .brand-name {
            font-family: 'Playfair Display', serif;
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--dark);
            line-height: 1.2;
        }
        .navbar-brand .brand-sub {
            font-size: .65rem;
            color: var(--mid);
            font-weight: 500;
            letter-spacing: .05em;
            text-transform: uppercase;
        }
        .navbar-nav {
            display: flex;
            align-items: center;
            gap: 2rem;
            list-style: none;
        }
        .navbar-nav a {
            font-size: .875rem;
            font-weight: 500;
            color: var(--mid);
            text-decoration: none;
            transition: color .2s;
            position: relative;
            padding-bottom: 2px;
        }
        .navbar-nav a::after {
            content: '';
            position: absolute;
            bottom: -2px; left: 0;
            width: 0; height: 2px;
            background: var(--green-main);
            border-radius: 2px;
            transition: width .2s;
        }
        .navbar-nav a:hover { color: var(--dark); }
        .navbar-nav a:hover::after,
        .navbar-nav a.active::after { width: 100%; }
        .navbar-nav a.active { color: var(--dark); font-weight: 600; }

        .navbar-cta {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            background: var(--green-main);
            color: #fff;
            padding: .55rem 1.25rem;
            border-radius: 50px;
            font-size: .85rem;
            font-weight: 700;
            text-decoration: none;
            transition: all .2s;
            border: 2px solid var(--green-main);
        }
        .navbar-cta:hover {
            background: var(--forest);
            border-color: var(--forest);
            transform: translateY(-1px);
            box-shadow: 0 4px 16px rgba(62,107,42,.25);
        }
        .navbar-toggle {
            display: none;
            background: none;
            border: none;
            cursor: pointer;
            padding: .4rem;
        }
        .navbar-toggle span {
            display: block;
            width: 22px; height: 2px;
            background: var(--dark);
            border-radius: 2px;
            margin: 5px 0;
            transition: all .2s;
        }

        /* ── GLOBAL BUTTONS ──────────────────────────── */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            padding: .8rem 1.75rem;
            border-radius: 50px;
            font-family: 'Inter', sans-serif;
            font-size: .875rem;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            border: 2px solid transparent;
            transition: all .2s;
        }
        .btn-primary {
            background: var(--green-main);
            color: #fff;
            border-color: var(--green-main);
        }
        .btn-primary:hover {
            background: var(--forest);
            border-color: var(--forest);
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(62,107,42,.3);
        }
        .btn-outline {
            background: transparent;
            color: var(--green-main);
            border-color: var(--green-main);
        }
        .btn-outline:hover {
            background: var(--green-main);
            color: #fff;
        }

        /* ══════════════════════════════════════════════
         *  FOOTER — Forest & Brass Edition
         *  Dulu flat satu warna olive (#2C3A1E) + aksen lime
         *  tunggal (#A8C85A) di semua elemen → terasa monoton.
         *  Sekarang: gradasi forest gelap untuk kedalaman, aksen
         *  emas/brass (--f-gold) untuk elemen utama (heading, brand,
         *  link, dot), dan sage redup (--f-sage) untuk ikon sekunder
         *  — dua lapis warna yang lebih kaya & pas untuk brand furniture.
         * ══════════════════════════════════════════════ */
        .footer {
            --f-bg-deep   : #14200D;
            --f-bg-glow   : #2F4A22;
            --f-bg-edge   : #0D1607;
            --f-gold      : #C9A227;
            --f-gold-h    : #E3C04A;
            --f-gold-soft : rgba(201,162,39,0.14);
            --f-line      : rgba(201,162,39,0.16);
            --f-sage      : #9FB87E;
            --f-sage-soft : rgba(159,184,126,0.14);
            --f-text      : #F3F5EA;
            --f-text-dim  : rgba(232,237,219,0.62);
            --f-text-faint: rgba(232,237,219,0.32);

            font-family: 'DM Sans', 'Inter', sans-serif;
            background: radial-gradient(135% 130% at 12% -15%, var(--f-bg-glow) 0%, var(--f-bg-deep) 48%, var(--f-bg-edge) 100%);
            color: var(--f-text-dim);
            position: relative;
            overflow: hidden;
        }

        /* subtle texture overlay — tint emas samar, bukan putih flat */
        .footer::after {
            content: '';
            position: absolute;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23C9A227' fill-opacity='0.025'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            pointer-events: none;
            z-index: 0;
        }

        /* ── Top CTA Banner ── */
        .footer-banner {
            position: relative;
            z-index: 1;
            background: linear-gradient(90deg, #233a18, #1b2c11);
            border-bottom: 1px solid var(--f-line);
            box-shadow: inset 0 1px 0 rgba(201,162,39,0.18);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 13px 48px;
            gap: 16px;
            flex-wrap: wrap;
        }
        .footer-banner-left {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .footer-banner-dot {
            width: 7px; height: 7px;
            border-radius: 50%;
            background: var(--f-gold);
            flex-shrink: 0;
            box-shadow: 0 0 0 3px var(--f-gold-soft);
        }
        .footer-banner-text {
            font-size: 12.5px;
            color: var(--f-text-dim);
            letter-spacing: 0.03em;
            font-weight: 400;
        }
        .footer-wa-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: #25D366;
            color: #fff;
            font-size: 13px;
            font-weight: 600;
            padding: 8px 22px;
            border-radius: 6px;
            text-decoration: none;
            letter-spacing: 0.02em;
            transition: background 0.15s, transform 0.15s;
            font-family: 'DM Sans', sans-serif;
        }
        .footer-wa-btn:hover {
            background: #1db954;
            transform: translateY(-1px);
        }
        .footer-wa-btn svg { flex-shrink: 0; }

        /* ── Main 4-col Grid ── */
        .footer-main {
            position: relative;
            z-index: 1;
            display: grid;
            grid-template-columns: 1.6fr 0.8fr 0.8fr 1.1fr;
            padding: 52px 48px 48px;
            gap: 0;
        }
        .footer-col { padding-right: 40px; }
        .footer-col:last-child { padding-right: 0; }

        /* Brand block */
        .footer-brand-row {
            display: flex;
            align-items: center;
            gap: 13px;
            margin-bottom: 22px;
        }
        .footer-brand-icon {
            width: 46px; height: 46px;
            border-radius: 8px;
            background: var(--f-gold-soft);
            border: 1px solid rgba(201,162,39,0.32);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .footer-brand-name {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 16px;
            font-weight: 700;
            color: var(--f-text);
            line-height: 1.2;
            letter-spacing: -0.01em;
        }
        .footer-brand-sub {
            font-size: 9.5px;
            font-weight: 600;
            color: var(--f-gold);
            letter-spacing: 0.18em;
            text-transform: uppercase;
            margin-top: 3px;
        }
        .footer-tagline {
            font-size: 13.5px;
            line-height: 1.85;
            color: var(--f-text-dim);
            max-width: 210px;
            margin-bottom: 24px;
            font-weight: 300;
        }

        /* Info badges */
        .footer-info-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .footer-info-item {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 11.5px;
            color: var(--f-text-dim);
            font-weight: 400;
        }
        .footer-info-icon {
            width: 28px; height: 28px;
            border-radius: 6px;
            background: var(--f-sage-soft);
            border: 1px solid rgba(159,184,126,0.22);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        /* Column headings with extending line */
        .footer-col-heading {
            font-size: 9px;
            font-weight: 600;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--f-gold);
            margin-bottom: 22px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .footer-col-heading::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--f-line);
            border-radius: 1px;
        }

        .footer-col ul { list-style: none; padding: 0; margin: 0; }
        .footer-col ul li { margin-bottom: 12px; }
        .footer-col ul a {
            font-size: 13.5px;
            color: var(--f-text-dim);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 9px;
            font-weight: 400;
            transition: color 0.15s, padding-left 0.15s;
        }
        .footer-col ul a:hover {
            color: var(--f-text);
            padding-left: 3px;
        }
        .footer-link-arrow {
            width: 14px; height: 14px;
            border-radius: 3px;
            background: var(--f-gold-soft);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-style: normal;
            font-size: 9px;
            color: rgba(201,162,39,0.6);
            transition: background 0.15s, color 0.15s;
            text-align: center;
            line-height: 14px;
        }
        .footer-col ul a:hover .footer-link-arrow {
            background: rgba(201,162,39,0.3);
            color: var(--f-gold-h);
        }

        /* Maps card */
        .footer-map-card {
            border-radius: 10px;
            overflow: hidden;
            border: 1px solid var(--f-line);
            background: rgba(255,255,255,0.025);
        }
        .footer-map-thumb {
            height: 88px;
            background: var(--f-bg-deep);
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .footer-map-grid {
            position: absolute; inset: 0;
            background-image:
                linear-gradient(rgba(201,162,39,0.13) 1px, transparent 1px),
                linear-gradient(90deg, rgba(201,162,39,0.13) 1px, transparent 1px);
            background-size: 22px 22px;
        }
        .footer-map-pin {
            position: relative;
            z-index: 2;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .footer-map-pin-head {
            width: 20px; height: 20px;
            border-radius: 50% 50% 50% 0;
            background: #E84040;
            transform: rotate(-45deg);
            box-shadow: 0 3px 10px rgba(232,64,64,0.45);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .footer-map-pin-core {
            width: 8px; height: 8px;
            background: #fff;
            border-radius: 50%;
            transform: rotate(45deg);
        }
        .footer-map-pin-shadow {
            width: 10px; height: 4px;
            border-radius: 50%;
            background: rgba(0,0,0,0.25);
            margin-top: 4px;
        }
        .footer-map-body { padding: 14px 15px; }
        .footer-map-eyebrow {
            font-size: 9px;
            font-weight: 600;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: rgba(201,162,39,0.7);
            margin-bottom: 5px;
        }
        .footer-map-title {
            font-size: 13px;
            font-weight: 600;
            color: rgba(243,245,234,0.9);
            margin-bottom: 11px;
            letter-spacing: -0.01em;
        }
        .footer-map-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            background: rgba(66,133,244,0.1);
            border: 1px solid rgba(66,133,244,0.22);
            border-radius: 7px;
            padding: 9px;
            font-size: 12.5px;
            font-weight: 600;
            color: #89B8F8;
            text-decoration: none;
            font-family: 'DM Sans', sans-serif;
            letter-spacing: 0.01em;
            transition: background 0.15s, border-color 0.15s;
        }
        .footer-map-btn:hover {
            background: rgba(66,133,244,0.18);
            border-color: rgba(66,133,244,0.35);
        }

        /* Bottom bar */
        .footer-bottom {
            position: relative;
            z-index: 1;
            margin: 0 48px;
            border-top: 1px solid rgba(201,162,39,0.12);
            padding: 18px 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }
        .footer-copyright {
            font-size: 11.5px;
            color: var(--f-text-faint);
            font-weight: 400;
        }
        .footer-made {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 11.5px;
            color: rgba(159,184,126,0.5);
        }

        /* ── RESPONSIVE ─────────────────────────────── */
        @media (max-width: 900px) {
            .navbar { padding: 0 1.5rem; }
            .navbar-nav { display: none; }
            .navbar-toggle { display: block; }
            .navbar-nav.open {
                display: flex;
                flex-direction: column;
                position: absolute;
                top: 70px; left: 0; right: 0;
                background: var(--ivory);
                border-bottom: 1.5px solid var(--border);
                padding: 1.5rem 2rem;
                gap: 1.25rem;
                box-shadow: 0 8px 24px rgba(30,60,20,.1);
                z-index: 99;
            }
            .footer-banner { padding: 13px 24px; }
            .footer-main {
                grid-template-columns: 1fr 1fr;
                gap: 32px 0;
                padding: 36px 24px 32px;
            }
            .footer-col { padding-right: 20px; }
            .footer-col:nth-child(2n) { padding-right: 0; }
            .footer-bottom { margin: 0 24px; }
        }

        @media (max-width: 560px) {
            .footer-main { grid-template-columns: 1fr; gap: 28px; }
            .footer-col { padding-right: 0 !important; }
            .footer-banner-text { display: none; }
        }
    </style>

    @stack('styles')
</head>
<body>

    {{-- ── NAVBAR ──────────────────────────────────────── --}}
    <nav class="navbar">
        <a href="/" class="navbar-brand">
            <div class="logo-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
                    <polyline points="9 22 9 12 15 12 15 22"/>
                </svg>
            </div>
            <div>
                <div class="brand-name">Artha Wangsa Sentosa</div>
                <div class="brand-sub">Furniture & Dekorasi</div>
            </div>
        </a>

        <ul class="navbar-nav" id="navMenu">
            <li><a href="/" class="{{ request()->is('/') ? 'active' : '' }}">Home</a></li>
            <li><a href="/produk" class="{{ request()->is('produk*') ? 'active' : '' }}">Koleksi</a></li>
            <li><a href="/#about">Tentang</a></li>
            <li><a href="https://wa.me/6287850307707" target="_blank">Kontak</a></li>
        </ul>

        <a href="https://wa.me/6287850307707" target="_blank" class="navbar-cta">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347"/>
            </svg>
            Hubungi Kami
        </a>

        <button class="navbar-toggle" id="navToggle" aria-label="Menu">
            <span></span><span></span><span></span>
        </button>
    </nav>

    {{-- ── CONTENT ─────────────────────────────────────── --}}
    @yield('content')

    {{-- ══════════════════════════════════════════════════
         FOOTER — Olive Edition
    ══════════════════════════════════════════════════ --}}
    <footer class="footer">



        {{-- Main Grid --}}
        <div class="footer-main">

            {{-- Col 1: Brand --}}
            <div class="footer-col">
                <div class="footer-brand-row">
                    <div class="footer-brand-icon">
                        <svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="#C9A227" stroke-width="1.7">
                            <path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
                            <polyline points="9 22 9 12 15 12 15 22"/>
                        </svg>
                    </div>
                    <div>
                        <div class="footer-brand-name">Artha Wangsa Sentosa</div>
                        <div class="footer-brand-sub">Furniture & Dekorasi</div>
                    </div>
                </div>
                <p class="footer-tagline">Hadirkan keindahan dan kenyamanan ke setiap sudut rumah Anda dengan sentuhan premium.</p>
                <div class="footer-info-list">
                    <div class="footer-info-item">
                        <div class="footer-info-icon">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="rgba(159,184,126,0.85)" stroke-width="2">
                                <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
                            </svg>
                        </div>
                        Senin – Sabtu &nbsp;·&nbsp; 08.00 – 17.00 WIB
                    </div>
                    <div class="footer-info-item">
                        <div class="footer-info-icon">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="rgba(159,184,126,0.85)" stroke-width="2">
                                <path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 9.8a19.79 19.79 0 01-3.07-8.63A2 2 0 012 .82h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.09 8.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/>
                            </svg>
                        </div>
                        +62 878-5030-7707
                    </div>
                </div>
            </div>

            {{-- Col 2: Navigasi --}}
            <div class="footer-col">
                <div class="footer-col-heading">Navigasi</div>
                <ul>
                    <li><a href="/"><span class="footer-link-arrow">›</span>Home</a></li>
                    <li><a href="/produk"><span class="footer-link-arrow">›</span>Koleksi</a></li>
                    <li><a href="/#about"><span class="footer-link-arrow">›</span>Tentang Kami</a></li>
                    <li><a href="/produk"><span class="footer-link-arrow">›</span>Promo</a></li>
                </ul>
            </div>

            {{-- Col 3: Layanan --}}
            <div class="footer-col">
                <div class="footer-col-heading">Layanan</div>
                <ul>
                    <li><a href="#"><span class="footer-link-arrow">›</span>Konsultasi Desain</a></li>
                    <li><a href="#"><span class="footer-link-arrow">›</span>Custom Furniture</a></li>
                    <li><a href="#"><span class="footer-link-arrow">›</span>Pengiriman</a></li>
                    <li><a href="#"><span class="footer-link-arrow">›</span>Pemasangan</a></li>
                </ul>
            </div>

            {{-- Col 4: Maps --}}
            <div class="footer-col">
                <div class="footer-col-heading">Lokasi Toko</div>
                <div class="footer-map-card">
                    <div class="footer-map-thumb">
                        <div class="footer-map-grid"></div>
                        <svg style="position:absolute;inset:0;opacity:0.2" width="100%" height="88" viewBox="0 0 220 88" preserveAspectRatio="none" aria-hidden="true">
                            <line x1="0" y1="28" x2="220" y2="42" stroke="#C9A227" stroke-width="2.5"/>
                            <line x1="0" y1="58" x2="220" y2="68" stroke="#C9A227" stroke-width="1.5"/>
                            <line x1="68" y1="0" x2="82" y2="88" stroke="#C9A227" stroke-width="2.5"/>
                            <line x1="130" y1="0" x2="148" y2="88" stroke="#C9A227" stroke-width="1.5"/>
                            <rect x="84" y="32" width="40" height="22" rx="2" fill="rgba(201,162,39,0.12)" stroke="#C9A227" stroke-width="1"/>
                        </svg>
                        <div class="footer-map-pin">
                            <div class="footer-map-pin-head">
                                <div class="footer-map-pin-core"></div>
                            </div>
                            <div class="footer-map-pin-shadow"></div>
                        </div>
                    </div>
                    <div class="footer-map-body">
                        <div class="footer-map-eyebrow">Artha Wangsa Sentosa</div>
                        <div class="footer-map-title">Temukan toko kami di sini</div>
                        <a href="https://maps.app.goo.gl/RueKtJEfmHT7bU9v9" class="footer-map-btn" target="_blank" rel="noopener">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#89B8F8" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/>
                                <circle cx="12" cy="10" r="3"/>
                            </svg>
                            Buka di Google Maps
                        </a>
                    </div>
                </div>
            </div>

        </div>{{-- /footer-main --}}

        {{-- Bottom bar --}}
        <div class="footer-bottom">
            <span class="footer-copyright">© {{ date('Y') }} Artha Wangsa Sentosa. All rights reserved.</span>
            <div class="footer-made">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="rgba(159,184,126,0.55)" stroke-width="2" aria-hidden="true">
                    <path d="M17 8C8 10 5.9 16.17 3.82 19.34a1 1 0 01-1.64-1.05C5.22 13.08 9.16 4 20 4c0 0-2 6-8 10"/>
                </svg>
                Furniture & Dekorasi Premium
            </div>
        </div>

    </footer>

    <script>
        const toggle = document.getElementById('navToggle');
        const menu   = document.getElementById('navMenu');
        if (toggle && menu) {
            toggle.addEventListener('click', () => menu.classList.toggle('open'));
        }
    </script>

    @stack('scripts')
</body>
</html>