<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ulasan {{ $product['name'] }} — ReKarya</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Alegreya+Sans:wght@400;500;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --rk-navy: #0D4271;
            --rk-bg: #E0F2EA;
            --rk-card: #FFFFFF;
            --rk-border: #D4E6DD;
            --rk-border-soft: #E5EFEA;
            --rk-teal: #16656E;
            --rk-teal-dark: #104E55;
            --rk-mint-soft: #E5F4EE;
            --rk-blue-soft: #E8F1F8;
            --rk-text-title: #0D4565;
            --rk-text: #1B3B4B;
            --rk-muted: #6C818D;
            --rk-gold: #F5B324;
            --rk-star-empty: #D5E0E5;
            --rk-panel-soft: #F3F8F6;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background-color: var(--rk-bg);
            color: var(--rk-text);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        /* Navbar */
        .navbar {
            background-color: var(--rk-navy);
            height: 70px;
            flex-shrink: 0;
            padding: 0 36px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            position: sticky;
            top: 0;
            z-index: 50;
            box-shadow: 0 4px 16px rgba(13, 66, 113, 0.14);
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }

        .brand-logo {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            flex-shrink: 0;
        }

        .brand-logo-img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
        }

        .brand-text {
            font-family: "Alegreya Sans", -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            font-size: 21px;
            font-weight: 800;
            letter-spacing: -0.3px;
            color: #FFFFFF;
        }

        .brand-text span {
            color: #54C495;
        }

        .search-bar {
            flex: 1;
            max-width: 480px;
            background: #FFFFFF;
            border-radius: 999px;
            height: 44px;
            padding: 0 6px 0 16px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .search-bar input {
            flex: 1;
            border: none;
            outline: none;
            font-size: 13.5px;
            font-family: inherit;
            color: var(--rk-text);
            background: transparent;
        }

        .search-btn {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            border: none;
            background: var(--rk-teal);
            color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }

        .nav-icon-btn {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.22);
            background: rgba(255, 255, 255, 0.08);
            color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .nav-user-pill {
            display: flex;
            align-items: center;
            gap: 7px;
            padding: 4px 12px 4px 4px;
            border-radius: 999px;
            border: 1px solid rgba(114, 214, 173, 0.6);
            background: rgba(255, 255, 255, 0.1);
            color: #FFFFFF;
            font-size: 12.5px;
            font-weight: 600;
        }

        .nav-user-avatar {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: #D8F0E5;
            color: var(--rk-navy);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Wrapper */
        .page-wrapper {
            flex: 1;
            width: 100%;
            max-width: 1120px;
            margin: 0 auto;
            padding: 20px 24px 40px;
        }

        /* Breadcrumb */
        .breadcrumb {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            font-size: 12px;
            color: var(--rk-teal);
            margin-bottom: 14px;
            font-weight: 500;
        }

        .breadcrumb a:hover {
            text-decoration: underline;
        }

        .breadcrumb .sep {
            color: #7D98A4;
        }

        .breadcrumb .current {
            color: var(--rk-text-title);
            font-weight: 700;
        }

        /* Alerts */
        .alert {
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 16px;
        }

        .alert-success {
            background: #E6F6EE;
            border: 1px solid #B7E4CC;
            color: #145E40;
        }

        .alert-danger {
            background: #FDECEC;
            border: 1px solid #F2C0C0;
            color: #962E2E;
        }

        /* Card */
        .card {
            background: var(--rk-card);
            border: 1px solid var(--rk-border);
            border-radius: 16px;
            padding: 22px 24px;
            margin-bottom: 16px;
        }

        /* Mini Banner Produk */
        .product-banner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            padding: 16px 20px;
        }

        .pb-left {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .pb-thumb {
            width: 64px;
            height: 64px;
            border-radius: 12px;
            background: #E9EFEA;
            border: 1px solid var(--rk-border-soft);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            flex-shrink: 0;
        }

        .pb-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .cat-pill {
            display: inline-block;
            font-size: 11px;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 999px;
            background: var(--rk-mint-soft);
            color: var(--rk-teal);
            border: 1px solid #C8E6D8;
            margin-bottom: 4px;
        }

        .cat-pill.blue {
            background: var(--rk-blue-soft);
            color: var(--rk-navy);
            border-color: #C9DDEC;
        }

        .pb-title {
            font-size: 16px;
            font-weight: 800;
            color: var(--rk-text-title);
            margin-bottom: 2px;
        }

        .pb-meta {
            font-size: 12px;
            color: var(--rk-muted);
        }

        .pb-meta strong {
            color: var(--rk-text-title);
        }

        .btn {
            font-family: inherit;
            font-size: 12.5px;
            font-weight: 700;
            padding: 9px 18px;
            border-radius: 9px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            cursor: pointer;
            transition: all 0.15s;
        }

        .btn-outline {
            background: #FFFFFF;
            border: 1px solid var(--rk-border);
            color: var(--rk-text-title);
        }

        .btn-outline:hover {
            background: #F2F9F6;
            border-color: var(--rk-teal);
        }

        .btn-primary {
            background: var(--rk-teal);
            border: 1px solid var(--rk-teal);
            color: #FFFFFF;
        }

        .btn-primary:hover {
            background: var(--rk-teal-dark);
        }

        /* Ringkasan Rating */
        .summary-layout {
            display: grid;
            grid-template-columns: 230px 1fr auto;
            gap: 28px;
            align-items: center;
        }

        .score-box {
            text-align: center;
            padding-right: 24px;
            border-right: 1px solid var(--rk-border-soft);
        }

        .score-big {
            font-size: 42px;
            font-weight: 800;
            color: var(--rk-text-title);
            line-height: 1;
            letter-spacing: -1px;
        }

        .score-big span {
            font-size: 16px;
            font-weight: 600;
            color: var(--rk-muted);
        }

        .score-stars {
            color: var(--rk-gold);
            font-size: 19px;
            letter-spacing: 2px;
            margin: 8px 0 6px;
        }

        .score-count {
            font-size: 12px;
            color: var(--rk-muted);
        }

        /* Bar Distribusi */
        .dist-list {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .dist-row {
            display: grid;
            grid-template-columns: 52px 1fr 42px;
            align-items: center;
            gap: 10px;
            font-size: 12px;
        }

        .dist-label {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-weight: 700;
            color: var(--rk-text-title);
        }

        .dist-label span {
            color: var(--rk-gold);
        }

        .dist-track {
            height: 8px;
            background: #EAF2EF;
            border-radius: 999px;
            overflow: hidden;
        }

        .dist-fill {
            height: 100%;
            background: linear-gradient(90deg, #F5B324, #F7C948);
            border-radius: 999px;
            transition: width 0.3s ease;
        }

        .dist-count {
            text-align: right;
            color: var(--rk-muted);
            font-weight: 600;
        }

        .summary-cta {
            text-align: right;
        }

        .summary-cta p {
            font-size: 11.5px;
            color: var(--rk-muted);
            margin-top: 8px;
            max-width: 190px;
            line-height: 1.4;
        }

        /* Toolbar Filter */
        .filter-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            padding-bottom: 16px;
            margin-bottom: 16px;
            border-bottom: 1px solid var(--rk-border-soft);
        }

        .filter-chips {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
        }

        .chip {
            font-size: 12px;
            font-weight: 600;
            padding: 6px 12px;
            border-radius: 999px;
            border: 1px solid var(--rk-border);
            background: #FFFFFF;
            color: var(--rk-text-title);
            transition: all 0.15s;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .chip:hover {
            border-color: var(--rk-teal);
            background: #F4FAF7;
        }

        .chip.active {
            background: var(--rk-teal);
            border-color: var(--rk-teal);
            color: #FFFFFF;
        }

        .sort-select {
            height: 34px;
            border: 1px solid var(--rk-border);
            border-radius: 8px;
            padding: 0 28px 0 10px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
            color: var(--rk-text-title);
            background-color: #FFFFFF;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' fill='none' stroke='%235B7380' stroke-width='2' stroke-linecap='round' stroke-linejoin='round' viewBox='0 0 24 24'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 8px center;
            appearance: none;
            cursor: pointer;
        }

        /* Daftar Ulasan */
        .sample-note {
            font-size: 11.5px;
            color: #54727F;
            background: var(--rk-panel-soft);
            border: 1px dashed #B9D4CA;
            border-radius: 9px;
            padding: 9px 12px;
            margin-bottom: 14px;
        }

        .review-list {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .review-card {
            border: 1px solid var(--rk-border-soft);
            border-radius: 12px;
            padding: 16px 18px;
            background: #FCFDFC;
        }

        .review-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 10px;
        }

        .reviewer-info {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .reviewer-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: var(--rk-mint-soft);
            color: var(--rk-teal);
            border: 1px solid #C8E6D8;
            font-size: 14px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .reviewer-name-row {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 7px;
        }

        .reviewer-name-row strong {
            font-size: 13px;
            font-weight: 800;
            color: var(--rk-text-title);
        }

        .verified-badge {
            font-size: 10.5px;
            font-weight: 700;
            color: #166B49;
            background: #E4F5EC;
            padding: 2px 8px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            gap: 3px;
        }

        .review-stars-row {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 2px;
        }

        .stars-inline {
            font-size: 12.5px;
            letter-spacing: 1px;
        }

        .stars-inline .on { color: var(--rk-gold); }
        .stars-inline .off { color: var(--rk-star-empty); }

        .review-date {
            font-size: 11.5px;
            color: var(--rk-muted);
        }

        .review-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-bottom: 10px;
        }

        .review-tag {
            font-size: 11px;
            font-weight: 600;
            color: var(--rk-teal);
            background: #ECF6F2;
            padding: 3px 9px;
            border-radius: 6px;
        }

        .review-text {
            font-size: 13px;
            line-height: 1.6;
            color: #36505E;
            margin-bottom: 12px;
        }

        .review-photo-btn {
            border: 1px solid var(--rk-border);
            border-radius: 10px;
            padding: 0;
            width: 92px;
            height: 92px;
            overflow: hidden;
            background: #F4F8F6;
            cursor: zoom-in;
            display: block;
            margin-bottom: 12px;
        }

        .review-photo-btn img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .review-footer {
            display: flex;
            align-items: center;
            justify-content: flex-end;
        }

        .btn-helpful {
            font-family: inherit;
            font-size: 11.5px;
            font-weight: 600;
            color: var(--rk-muted);
            background: #FFFFFF;
            border: 1px solid var(--rk-border-soft);
            border-radius: 8px;
            padding: 5px 11px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            cursor: pointer;
            transition: all 0.15s;
        }

        .btn-helpful:hover,
        .btn-helpful.liked {
            border-color: var(--rk-teal);
            color: var(--rk-teal);
            background: var(--rk-mint-soft);
        }

        .empty-state {
            text-align: center;
            padding: 36px 20px;
            color: var(--rk-muted);
            font-size: 13px;
        }

        /* Lightbox Modal */
        .lightbox {
            position: fixed;
            inset: 0;
            background: rgba(6, 30, 46, 0.8);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 100;
            padding: 20px;
        }

        .lightbox.open {
            display: flex;
        }

        .lightbox img {
            max-width: 90vw;
            max-height: 85vh;
            border-radius: 12px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.4);
        }

        .lightbox-close {
            position: absolute;
            top: 20px;
            right: 24px;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            border: none;
            background: #FFFFFF;
            color: var(--rk-navy);
            font-size: 22px;
            font-weight: 700;
            cursor: pointer;
        }

        /* Footer */
        .footer {
            background-color: var(--rk-navy);
            color: #D7E5EE;
            padding: 18px 36px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 12.5px;
        }

        .footer-links {
            display: flex;
            gap: 24px;
            font-weight: 600;
        }

        .footer-links a:hover {
            color: #54C495;
        }

        /* Responsif */
        @media (max-width: 960px) {
            .summary-layout {
                grid-template-columns: 1fr;
                gap: 18px;
            }
            .score-box {
                border-right: none;
                border-bottom: 1px solid var(--rk-border-soft);
                padding-right: 0;
                padding-bottom: 16px;
            }
            .summary-cta {
                text-align: left;
            }
            .summary-cta p {
                max-width: none;
            }
        }

        @media (max-width: 640px) {
            .navbar {
                padding: 12px 16px;
                height: auto;
                flex-wrap: wrap;
            }
            .search-bar {
                order: 3;
                width: 100%;
                max-width: none;
            }
            .page-wrapper {
                padding: 16px;
            }
            .card {
                padding: 18px;
            }
            .footer {
                padding: 16px;
                flex-direction: column;
                gap: 8px;
                text-align: center;
            }
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <header class="navbar">
        <a href="{{ route('home') }}" class="brand">
            <div class="brand-logo">
                @if (file_exists(public_path('images/logo-rekarya.png')))
                    <img src="{{ asset('images/logo-rekarya.png') }}" alt="Logo ReKarya" class="brand-logo-img">
                @else
                    <svg viewBox="15 9 35 47" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" class="brand-logo-img">
                        <path d="M19.2 39.0 C14.0 29.0 20.5 20.5 32.2 18.0 C38.5 16.6 43.0 14.0 46.5 10.2 C42.5 15.0 36.5 19.2 29.8 24.5 C24.5 28.8 21.0 33.8 19.2 39.0 Z" fill="#67BC8C" />
                        <path d="M46.5 10.2 C51.0 22.0 47.0 36.5 36.5 41.8 C31.2 44.5 25.5 44.0 22.2 44.0 C21.2 47.2 21.2 50.8 21.2 53.6 C19.6 54.6 18.2 54.6 18.2 53.6 C18.2 49.0 19.2 43.8 22.2 38.8 C26.8 31.2 33.8 24.2 40.8 19.2 C42.8 17.6 44.8 15.0 46.5 10.2 Z" fill="#226D7F" />
                        <path d="M25.2 37.5 C30.2 31.0 36.8 24.5 43.2 18.8 C44.0 27.5 39.2 35.8 32.5 38.6 C29.2 39.8 26.8 39.0 25.2 37.5 Z" fill="#67BC8C" />
                    </svg>
                @endif
            </div>
            <div class="brand-text">Re<span>Karya</span></div>
        </a>

        <form action="{{ route('home') }}" method="GET" class="search-bar">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#6C818D" stroke-width="2" stroke-linecap="round">
                <circle cx="11" cy="11" r="7"/>
                <path d="m20 20-3.5-3.5"/>
            </svg>
            <input type="text" name="q" placeholder="Cari bahan olahan &amp; kreasi daur ulang...">
            <button type="submit" class="search-btn" aria-label="Cari">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m9 6 6 6-6 6"/>
                </svg>
            </button>
        </form>

        <div class="nav-actions">
            <a href="{{ route('cart.index') }}" class="nav-icon-btn" aria-label="Keranjang">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="9" cy="20" r="1.5"/>
                    <circle cx="18" cy="20" r="1.5"/>
                    <path d="M2 3h3l2.5 12.5a2 2 0 0 0 2 1.5h8.8a2 2 0 0 0 1.9-1.4L22 7H6"/>
                </svg>
            </a>
            <a href="{{ route('notifications.index') }}" class="nav-icon-btn" aria-label="Notifikasi">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 8a6 6 0 1 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/>
                    <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                </svg>
            </a>
            @auth
                <a href="{{ route('account.index') }}" class="nav-user-pill">
                    <span class="nav-user-avatar">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor">
                            <circle cx="12" cy="8" r="4"/>
                            <path d="M4 20c0-4 3.6-6.5 8-6.5s8 2.5 8 6.5"/>
                        </svg>
                    </span>
                    <span>Akun</span>
                </a>
            @else
                <a href="{{ route('login') }}" class="nav-user-pill" style="padding: 7px 14px;">Masuk</a>
            @endauth
        </div>
    </header>

    <main class="page-wrapper">

        <!-- Breadcrumb -->
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Beranda</a>
            <span class="sep">&rsaquo;</span>
            <a href="{{ route('home', ['kategori' => $product['raw_category']]) }}">{{ $product['category'] }}</a>
            <span class="sep">&rsaquo;</span>
            <a href="{{ route('products.show', $product['id']) }}">{{ $product['name'] }}</a>
            <span class="sep">&rsaquo;</span>
            <span class="current">Ulasan Produk</span>
        </nav>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <!-- Banner Produk Ringkas -->
        <section class="card product-banner">
            <div class="pb-left">
                <div class="pb-thumb">
                    @if (!empty($product['image']))
                        <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}">
                    @else
                        <svg width="36" height="36" viewBox="0 0 240 240" fill="none">
                            <rect x="44" y="34" width="152" height="172" rx="14" fill="#FAF5EB" stroke="#D5C7AE" stroke-width="8"/>
                            <path d="M148 96C128 96 112 110 112 132C112 134 114 136 116 136C136 134 148 118 148 96Z" fill="#70C79E"/>
                        </svg>
                    @endif
                </div>
                <div>
                    <span class="cat-pill {{ $product['category'] === 'Kreasi Jadi' ? 'blue' : '' }}">{{ $product['category'] }}</span>
                    <div class="pb-title">{{ $product['name'] }}</div>
                    <div class="pb-meta">
                        <strong>Rp {{ number_format($product['price'], 0, ',', '.') }}</strong> &middot; {{ $product['seller_name'] }}
                    </div>
                </div>
            </div>
            <a href="{{ route('products.show', $product['id']) }}" class="btn btn-outline">&larr; Kembali ke Produk</a>
        </section>

        <!-- Ringkasan Rating & Distribusi -->
        <section class="card">
            <div class="summary-layout">
                <div class="score-box">
                    <div class="score-big">{{ number_format($avgRating, 1) }}<span> / 5</span></div>
                    <div class="score-stars">
                        @for ($i = 1; $i <= 5; $i++)
                            <span style="color: {{ $i <= round($avgRating) ? 'var(--rk-gold)' : 'var(--rk-star-empty)' }};">&#9733;</span>
                        @endfor
                    </div>
                    <div class="score-count">Berdasarkan <strong>{{ $totalReviews }}</strong> ulasan pembeli</div>
                </div>

                <div class="dist-list">
                    @for ($star = 5; $star >= 1; $star--)
                        <a href="{{ route('products.reviews', array_filter(['id' => $product['id'], 'rating' => $star, 'sort' => $sort !== 'latest' ? $sort : null])) }}" class="dist-row">
                            <span class="dist-label">{{ $star }} <span>&#9733;</span></span>
                            <div class="dist-track">
                                <div class="dist-fill" style="width: {{ $distribution[$star]['percent'] }}%;"></div>
                            </div>
                            <span class="dist-count">{{ $distribution[$star]['count'] }}</span>
                        </a>
                    @endfor
                </div>

                <div class="summary-cta">
                    <a href="{{ route('products.reviews.create', $product['id']) }}" class="btn btn-primary">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 20h9"/>
                            <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/>
                        </svg>
                        Tulis Ulasan
                    </a>
                    <p>Bagikan pengalamanmu agar pembeli lain makin yakin memilih produk daur ulang ini.</p>
                </div>
            </div>
        </section>

        <!-- Daftar Ulasan Lebar Penuh -->
        <section class="card">
            <div class="filter-bar">
                <div class="filter-chips">
                    <a href="{{ route('products.reviews', ['id' => $product['id'], 'sort' => $sort !== 'latest' ? $sort : null]) }}"
                       class="chip {{ !$selectedRating && !$hasPhoto ? 'active' : '' }}">
                        Semua ({{ $totalReviews }})
                    </a>

                    @for ($star = 5; $star >= 1; $star--)
                        <a href="{{ route('products.reviews', array_filter(['id' => $product['id'], 'rating' => $star, 'foto' => $hasPhoto ? 1 : null, 'sort' => $sort !== 'latest' ? $sort : null])) }}"
                           class="chip {{ (string) $selectedRating === (string) $star ? 'active' : '' }}">
                            {{ $star }} <span style="color: {{ (string) $selectedRating === (string) $star ? '#FFE28A' : 'var(--rk-gold)' }};">&#9733;</span> ({{ $distribution[$star]['count'] }})
                        </a>
                    @endfor

                    <a href="{{ route('products.reviews', array_filter(['id' => $product['id'], 'rating' => $selectedRating, 'foto' => $hasPhoto ? null : 1, 'sort' => $sort !== 'latest' ? $sort : null])) }}"
                       class="chip {{ $hasPhoto ? 'active' : '' }}">
                        Dengan Foto ({{ $withPhotoCount }})
                    </a>
                </div>

                <form method="GET" action="{{ route('products.reviews', $product['id']) }}">
                    @if ($selectedRating)
                        <input type="hidden" name="rating" value="{{ $selectedRating }}">
                    @endif
                    @if ($hasPhoto)
                        <input type="hidden" name="foto" value="1">
                    @endif
                    <select name="sort" class="sort-select" onchange="this.form.submit()" aria-label="Urutkan ulasan">
                        <option value="latest" {{ $sort === 'latest' ? 'selected' : '' }}>Terbaru</option>
                        <option value="highest" {{ $sort === 'highest' ? 'selected' : '' }}>Rating Tertinggi</option>
                        <option value="lowest" {{ $sort === 'lowest' ? 'selected' : '' }}>Rating Terendah</option>
                    </select>
                </form>
            </div>

            @if ($usingSample)
                <div class="sample-note">
                    Menampilkan contoh ulasan sementara. Ulasan baru yang kamu kirim akan otomatis tersimpan dan menggantikan data contoh ini.
                </div>
            @endif

            <div class="review-list">
                @forelse ($reviews as $review)
                    <article class="review-card">
                        <div class="review-top">
                            <div class="reviewer-info">
                                <div class="reviewer-avatar">{{ strtoupper(mb_substr($review['name'], 0, 1)) }}</div>
                                <div>
                                    <div class="reviewer-name-row">
                                        <strong>{{ $review['name'] }}</strong>
                                        @if (!empty($review['verified']))
                                            <span class="verified-badge">
                                                <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="m5 12 5 5L20 7"/>
                                                </svg>
                                                Pembeli Terverifikasi
                                            </span>
                                        @endif
                                    </div>
                                    <div class="review-stars-row">
                                        <span class="stars-inline">
                                            @for ($s = 1; $s <= 5; $s++)
                                                <span class="{{ $s <= $review['rating'] ? 'on' : 'off' }}">&#9733;</span>
                                            @endfor
                                        </span>
                                        <span class="review-date">{{ $review['date_label'] }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if (!empty($review['tags']))
                            <div class="review-tags">
                                @foreach ($review['tags'] as $tag)
                                    <span class="review-tag">{{ $tag }}</span>
                                @endforeach
                            </div>
                        @endif

                        <p class="review-text">{{ $review['comment'] }}</p>

                        @if (!empty($review['photo']))
                            <button type="button" class="review-photo-btn" data-lightbox-src="{{ $review['photo'] }}" aria-label="Lihat foto ulasan">
                                <img src="{{ $review['photo'] }}" alt="Foto ulasan dari {{ $review['name'] }}">
                            </button>
                        @endif

                        <div class="review-footer">
                            <button type="button" class="btn-helpful" data-count="{{ $review['helpful_count'] }}">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M7 10v12"/>
                                    <path d="M15 5.88 14 10h5.83a2 2 0 0 1 1.92 2.56l-2.33 8A2 2 0 0 1 17.5 22H4a2 2 0 0 1-2-2v-8a2 2 0 0 1 2-2h2.76a2 2 0 0 0 1.79-1.11L12 2a3.13 3.13 0 0 1 3 3.88Z"/>
                                </svg>
                                Membantu (<span class="helpful-num">{{ $review['helpful_count'] }}</span>)
                            </button>
                        </div>
                    </article>
                @empty
                    <div class="empty-state">
                        Tidak ada ulasan yang cocok dengan filter ini.
                        <div style="margin-top: 10px;">
                            <a href="{{ route('products.reviews', $product['id']) }}" class="btn btn-outline">Reset Filter</a>
                        </div>
                    </div>
                @endforelse
            </div>
        </section>

    </main>

    <!-- Footer -->
    <footer class="footer">
        <div>&copy; 2026 ReKarya &mdash; Universitas YARSI</div>
        <div class="footer-links">
            <a href="{{ route('home') }}">Beranda</a>
            <a href="{{ route('home') }}">Katalog Produk</a>
        </div>
    </footer>

    <!-- Lightbox Foto Ulasan -->
    <div class="lightbox" id="lightbox" role="dialog" aria-modal="true" aria-label="Foto ulasan ukuran penuh">
        <button type="button" class="lightbox-close" id="lightboxClose" aria-label="Tutup">&times;</button>
        <img id="lightboxImg" src="" alt="Foto ulasan">
    </div>

    <script>
        // Toggle tombol Membantu (sisi tampilan)
        document.querySelectorAll('.btn-helpful').forEach((btn) => {
            btn.addEventListener('click', () => {
                const numEl = btn.querySelector('.helpful-num');
                const base = parseInt(btn.dataset.count, 10) || 0;
                const liked = btn.classList.toggle('liked');
                numEl.textContent = liked ? base + 1 : base;
            });
        });

        // Lightbox foto ulasan
        const lightbox = document.getElementById('lightbox');
        const lightboxImg = document.getElementById('lightboxImg');
        const closeLightbox = () => lightbox?.classList.remove('open');

        document.querySelectorAll('[data-lightbox-src]').forEach((btn) => {
            btn.addEventListener('click', () => {
                lightboxImg.src = btn.dataset.lightboxSrc;
                lightbox.classList.add('open');
            });
        });

        document.getElementById('lightboxClose')?.addEventListener('click', closeLightbox);
        lightbox?.addEventListener('click', (e) => {
            if (e.target === lightbox) closeLightbox();
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeLightbox();
        });
    </script>
</body>
</html>
