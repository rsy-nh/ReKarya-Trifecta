<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product['name'] }} — ReKarya</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Alegreya+Sans:wght@400;500;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --rk-navy: #0B4567;
            --rk-navy-dark: #083956;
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
            --rk-panel-soft: #F0F6F5;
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

        .navbar {
            background-color: #0D4271;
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
            text-decoration: none;
        }

        .brand-logo {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: #FFFFFF;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            overflow: hidden;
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
            border: 1px solid rgba(255, 255, 255, 0.2);
            background: rgba(255, 255, 255, 0.08);
            color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .nav-user-pill {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px 4px 4px;
            border-radius: 999px;
            border: 1px solid rgba(114, 214, 173, 0.55);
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

        /* Wrapper Konten */
        .page-wrapper {
            flex: 1;
            width: 100%;
            max-width: 1180px;
            margin: 0 auto;
            padding: 20px 24px 36px;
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

        /* Alert */
        .alert {
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 16px;
            background: #E6F6EE;
            border: 1px solid #B7E4CC;
            color: #145E40;
        }

        /* Card Dasar */
        .card {
            background: var(--rk-card);
            border: 1px solid var(--rk-border);
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 16px;
        }

        /* Grid Utama Produk */
        .product-main {
            display: grid;
            grid-template-columns: 380px 1fr;
            gap: 32px;
            align-items: start;
        }

        /* Galeri */
        .main-image-box {
            width: 100%;
            aspect-ratio: 1 / 1;
            border-radius: 14px;
            background: #E9EFEA;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            margin-bottom: 12px;
        }

        .main-image-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .thumb-row {
            display: flex;
            gap: 10px;
        }

        .thumb-btn {
            width: 68px;
            height: 68px;
            border-radius: 10px;
            border: 1.5px solid var(--rk-border);
            background: #EFF5F2;
            padding: 4px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            transition: border-color 0.15s;
        }

        .thumb-btn.active {
            border-color: var(--rk-teal);
            background: #FFFFFF;
            box-shadow: 0 0 0 2px rgba(22, 101, 110, 0.12);
        }

        .thumb-btn img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 6px;
        }

        /* Info Produk */
        .product-title-row {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 10px;
        }

        .cat-pill {
            display: inline-block;
            font-size: 11px;
            font-weight: 700;
            padding: 4px 11px;
            border-radius: 999px;
            background: var(--rk-mint-soft);
            color: var(--rk-teal);
            border: 1px solid #C8E6D8;
            white-space: nowrap;
        }

        .cat-pill.blue {
            background: var(--rk-blue-soft);
            color: var(--rk-navy);
            border-color: #C9DDEC;
        }

        .product-title {
            font-size: 21px;
            font-weight: 800;
            color: var(--rk-text-title);
            line-height: 1.25;
        }

        .stats-row {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 14px;
            font-size: 12.5px;
            color: var(--rk-muted);
            margin-bottom: 16px;
        }

        .stats-row a:hover {
            color: var(--rk-teal);
        }

        .rating-group {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .rating-score {
            font-weight: 800;
            color: var(--rk-teal);
            text-decoration: underline;
            text-underline-offset: 3px;
        }

        .stars {
            color: var(--rk-gold);
            letter-spacing: 1px;
            font-size: 13px;
        }

        .stat-divider {
            width: 1px;
            height: 14px;
            background: var(--rk-border);
        }

        .stats-row strong {
            color: var(--rk-text-title);
        }

        /* Banner Harga */
        .price-banner {
            background: var(--rk-panel-soft);
            border: 1px solid var(--rk-border-soft);
            border-radius: 11px;
            padding: 14px 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 20px;
        }

        .price-amount {
            font-size: 26px;
            font-weight: 800;
            color: var(--rk-text-title);
            letter-spacing: -0.4px;
        }

        .discount-pill {
            font-size: 11px;
            font-weight: 700;
            color: var(--rk-teal);
            background: #E2F4EC;
            border: 1px solid #BFE3D3;
            padding: 5px 12px;
            border-radius: 999px;
        }

        /* Baris Form & Opsi */
        .option-row {
            display: grid;
            grid-template-columns: 125px 1fr;
            gap: 12px;
            align-items: center;
            margin-bottom: 14px;
            font-size: 12.5px;
        }

        .option-label {
            color: var(--rk-muted);
            font-weight: 500;
        }

        .option-value-text {
            font-weight: 700;
            color: var(--rk-text-title);
        }

        .pill-group {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .option-pill {
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
            color: var(--rk-text-title);
            background: #FFFFFF;
            border: 1px solid var(--rk-border);
            border-radius: 8px;
            padding: 7px 13px;
            cursor: pointer;
            transition: all 0.15s;
        }

        .option-pill span {
            color: var(--rk-muted);
            font-weight: 500;
        }

        .option-pill:hover {
            border-color: var(--rk-teal);
        }

        .option-pill.active {
            border: 1.5px solid var(--rk-teal);
            background: #E9F6F1;
            color: var(--rk-teal-dark);
            font-weight: 700;
        }

        .option-pill.active span {
            color: var(--rk-teal);
        }

        /* Stepper Kuantitas */
        .qty-wrap {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .qty-stepper {
            display: inline-flex;
            align-items: center;
            border: 1px solid var(--rk-border);
            border-radius: 8px;
            overflow: hidden;
            background: #FFFFFF;
        }

        .qty-btn {
            width: 32px;
            height: 32px;
            border: none;
            background: #FFFFFF;
            color: var(--rk-text-title);
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .qty-btn:hover {
            background: var(--rk-mint-soft);
        }

        .qty-input {
            width: 46px;
            height: 32px;
            border: none;
            border-left: 1px solid var(--rk-border-soft);
            border-right: 1px solid var(--rk-border-soft);
            text-align: center;
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            color: var(--rk-text-title);
            outline: none;
            -moz-appearance: textfield;
        }

        .qty-input::-webkit-outer-spin-button,
        .qty-input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        .stock-note {
            font-size: 12px;
            color: var(--rk-muted);
        }

        .stock-note strong {
            color: var(--rk-text-title);
        }

        /* Total Bayar */
        .total-row {
            margin-top: 16px;
            padding-top: 14px;
            border-top: 1px solid var(--rk-border-soft);
        }

        .total-price {
            font-size: 15.5px;
            font-weight: 800;
            color: var(--rk-text-title);
            margin-right: 6px;
        }

        .total-breakdown {
            font-size: 11.5px;
            color: var(--rk-muted);
        }

        /* Tombol Aksi */
        .cta-row {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 18px;
            flex-wrap: wrap;
        }

        .btn-cta {
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            height: 44px;
            padding: 0 26px;
            border-radius: 9px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            cursor: pointer;
            transition: all 0.15s;
        }

        .btn-cart {
            background: #F4FAF7;
            border: 1.5px solid var(--rk-teal);
            color: var(--rk-teal);
        }

        .btn-cart:hover {
            background: #E4F4EE;
        }

        .btn-buy {
            background: var(--rk-teal);
            border: 1.5px solid var(--rk-teal);
            color: #FFFFFF;
            padding: 0 34px;
        }

        .btn-buy:hover {
            background: var(--rk-teal-dark);
        }

        /* Kartu Penjual */
        .seller-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            padding: 18px 24px;
        }

        .seller-left {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .seller-avatar {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            border: 2px solid #48B385;
            background: #ECF7F2;
            color: var(--rk-navy);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .seller-meta strong {
            display: block;
            font-size: 14px;
            font-weight: 800;
            color: var(--rk-text-title);
        }

        .seller-meta span {
            font-size: 11.5px;
            color: var(--rk-muted);
        }

        .seller-stats {
            display: flex;
            align-items: center;
            gap: 24px;
        }

        .seller-stat {
            text-align: center;
        }

        .seller-stat small {
            display: block;
            font-size: 11px;
            color: var(--rk-muted);
            margin-bottom: 2px;
        }

        .seller-stat strong {
            font-size: 13.5px;
            font-weight: 800;
            color: var(--rk-teal);
        }

        .seller-divider {
            width: 1px;
            height: 28px;
            background: var(--rk-border-soft);
        }

        /* Section Title dalam Card */
        .card-heading {
            font-size: 15px;
            font-weight: 800;
            color: var(--rk-text-title);
            padding-bottom: 12px;
            margin-bottom: 16px;
            border-bottom: 1px solid var(--rk-border-soft);
        }

        .card-heading-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }

        .card-heading-row h2 {
            font-size: 15px;
            font-weight: 800;
            color: var(--rk-text-title);
            margin: 0;
        }

        /* Grid Spesifikasi */
        .spec-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px 48px;
            margin-bottom: 18px;
        }

        .spec-item {
            display: grid;
            grid-template-columns: 115px 1fr;
            font-size: 12.5px;
        }

        .spec-item span {
            color: var(--rk-muted);
        }

        .spec-item strong {
            color: var(--rk-text-title);
            font-weight: 700;
        }

        .desc-heading {
            font-size: 12.5px;
            font-weight: 800;
            color: var(--rk-text-title);
            margin-bottom: 6px;
        }

        .desc-text {
            font-size: 12.5px;
            line-height: 1.65;
            color: #46606E;
        }

        /* Penilaian Produk */
        .review-summary {
            background: #F4F9F8;
            border: 1px solid var(--rk-border-soft);
            border-radius: 10px;
            padding: 14px 18px;
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 14px;
            margin-bottom: 14px;
        }

        .review-score-big {
            font-size: 14px;
            color: var(--rk-muted);
        }

        .review-score-big strong {
            font-size: 20px;
            font-weight: 800;
            color: var(--rk-teal);
            margin-right: 3px;
        }

        .review-item {
            display: flex;
            gap: 12px;
            padding: 14px 0;
            border-bottom: 1px solid var(--rk-border-soft);
        }

        .review-item:last-child {
            border-bottom: none;
            padding-bottom: 2px;
        }

        .review-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: var(--rk-mint-soft);
            color: var(--rk-teal);
            font-size: 13px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .review-body strong {
            display: block;
            font-size: 12.5px;
            font-weight: 700;
            color: var(--rk-text-title);
            margin-bottom: 2px;
        }

        .review-body .stars {
            display: block;
            font-size: 11px;
            margin-bottom: 5px;
        }

        .review-body p {
            font-size: 12.5px;
            color: #4A6370;
            line-height: 1.5;
        }

        /* Produk Lainnya */
        .section-top-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 26px 0 14px;
        }

        .section-top-bar h2 {
            font-size: 16px;
            font-weight: 800;
            color: var(--rk-text-title);
        }

        .see-all-link {
            font-size: 12.5px;
            font-weight: 700;
            color: var(--rk-teal);
        }

        .see-all-link:hover {
            text-decoration: underline;
        }

        .related-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
        }

        .product-card {
            background: #FFFFFF;
            border: 1px solid var(--rk-border);
            border-radius: 14px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            transition: transform 0.15s, box-shadow 0.15s;
        }

        .product-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 24px rgba(11, 69, 103, 0.08);
        }

        .pc-thumb {
            height: 175px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .pc-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .pc-thumb.bg-tote { background: #EDF3F7; }
        .pc-thumb.bg-pot { background: #F1F5F4; }
        .pc-thumb.bg-lamp { background: #0C2A40; }
        .pc-thumb.bg-paper { background: #E9EFEA; }

        .pc-body {
            padding: 13px 15px 15px;
            display: flex;
            flex-direction: column;
            gap: 7px;
            flex: 1;
        }

        .pc-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 11px;
            color: var(--rk-muted);
        }

        .pc-rating {
            display: inline-flex;
            align-items: center;
            gap: 3px;
            color: #4F6875;
            font-weight: 600;
        }

        .pc-rating .star {
            color: var(--rk-gold);
        }

        .pc-title {
            font-size: 13.5px;
            font-weight: 800;
            color: var(--rk-text-title);
            line-height: 1.35;
        }

        .pc-footer {
            margin-top: auto;
            padding-top: 6px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .pc-price {
            font-size: 15px;
            font-weight: 800;
            color: var(--rk-text-title);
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
            .product-main {
                grid-template-columns: 1fr;
                gap: 22px;
            }
            .spec-grid {
                grid-template-columns: 1fr;
            }
            .related-grid {
                grid-template-columns: repeat(2, 1fr);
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
            .option-row {
                grid-template-columns: 1fr;
                gap: 6px;
            }
            .cta-row .btn-cta {
                flex: 1;
                padding: 0 14px;
            }
            .related-grid {
                grid-template-columns: 1fr;
            }
            .seller-stats {
                width: 100%;
                justify-content: space-between;
                gap: 10px;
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

    <!-- Konten Detail Produk -->
    <main class="page-wrapper">

        <!-- Breadcrumb -->
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Beranda</a>
            <span class="sep">&rsaquo;</span>
            <a href="{{ route('home', ['kategori' => $product['category']]) }}">{{ \Illuminate\Support\Str::headline($product['category']) }}</a>
            <span class="sep">&rsaquo;</span>
            <span class="current">{{ $product['name'] }}</span>
        </nav>

        @if (session('status') || session('success'))
            <div class="alert">{{ session('status') ?? session('success') }}</div>
        @endif

        <!-- Kartu Detail Utama -->
        <section class="card">
            <div class="product-main">
                <!-- Galeri Kiri -->
                <div>
                    <div class="main-image-box" id="mainPreview">
                        @if (!empty($product['gallery']))
                            <img id="mainPreviewImg" src="{{ $product['gallery'][0] }}" alt="{{ $product['name'] }}">
                        @else
                            <div id="mainPreviewArt">
                                @switch($product['art'])
                                    @case('tote')
                                        <svg width="210" height="210" viewBox="0 0 220 220" fill="none">
                                            <path d="M84 82C84 48 136 48 136 82" stroke="#184C63" stroke-width="10" stroke-linecap="round"/>
                                            <rect x="52" y="76" width="116" height="106" rx="10" fill="#184C63"/>
                                            <rect x="52" y="76" width="58" height="36" fill="#4BA58A"/>
                                            <rect x="110" y="76" width="58" height="36" fill="#0E3449"/>
                                            <rect x="52" y="112" width="38" height="36" fill="#1D6673"/>
                                            <rect x="90" y="112" width="40" height="36" fill="#287B7D"/>
                                            <rect x="130" y="112" width="38" height="36" fill="#123C54"/>
                                            <rect x="52" y="148" width="58" height="34" fill="#63B49B"/>
                                            <rect x="110" y="148" width="58" height="34" fill="#236478"/>
                                        </svg>
                                        @break
                                    @case('pot')
                                        <svg width="230" height="190" viewBox="0 0 240 180" fill="none">
                                            <rect x="28" y="34" width="184" height="112" rx="14" fill="#FFFFFF" stroke="#0B4567" stroke-width="2.5"/>
                                            <polygon points="56,64 90,56 72,88" fill="#50B184"/>
                                            <polygon points="104,68 134,58 118,88" fill="#144F6B"/>
                                            <polygon points="148,58 178,76 154,84" fill="#0E3F5B"/>
                                            <polygon points="122,94 150,104 128,128" fill="#E39B1D"/>
                                        </svg>
                                        @break
                                    @case('lamp')
                                        <svg width="220" height="220" viewBox="0 0 220 220" fill="none">
                                            <circle cx="110" cy="116" r="68" fill="#3B545A"/>
                                            <rect x="96" y="42" width="28" height="18" rx="4" fill="#C49A52"/>
                                            <rect x="86" y="88" width="48" height="58" rx="12" fill="#3E6254" stroke="#E0E9DE" stroke-width="2"/>
                                            <circle cx="102" cy="114" r="3" fill="#FFE071"/>
                                            <circle cx="118" cy="108" r="2.8" fill="#FFE071"/>
                                            <circle cx="112" cy="126" r="3.2" fill="#FFE071"/>
                                            <circle cx="104" cy="134" r="2.2" fill="#FFE071"/>
                                        </svg>
                                        @break
                                    @default
                                        <svg width="240" height="240" viewBox="0 0 240 240" fill="none">
                                            <g transform="rotate(-7 115 125)">
                                                <rect x="52" y="54" width="128" height="134" rx="8" fill="#E5D5B9" stroke="#CBB795" stroke-width="2"/>
                                            </g>
                                            <rect x="64" y="48" width="128" height="136" rx="8" fill="#FAF5EB" stroke="#D5C7AE" stroke-width="2"/>
                                            <path d="M140 104C125 104 114 113 114 128C114 129.5 115.2 130.7 116.7 130.7C131 129 140 118 140 104Z" fill="#70C79E"/>
                                        </svg>
                                @endswitch
                            </div>
                        @endif
                    </div>

                    <!-- Thumbnail -->
                    <div class="thumb-row">
                        @if (!empty($product['gallery']))
                            @foreach ($product['gallery'] as $idx => $imgUrl)
                                <button type="button" class="thumb-btn {{ $idx === 0 ? 'active' : '' }}" data-img="{{ $imgUrl }}">
                                    <img src="{{ $imgUrl }}" alt="Thumbnail {{ $idx + 1 }}">
                                </button>
                            @endforeach
                        @else
                            <button type="button" class="thumb-btn active" data-bg="#E9EFEA" aria-label="Tampilan utama">
                                <div style="width:100%;height:100%;border-radius:6px;background:#FAF5EB;border:1px solid #D8CBB4;"></div>
                            </button>
                            <button type="button" class="thumb-btn" data-bg="#E3DDD1" aria-label="Tekstur kertas">
                                <div style="width:100%;height:100%;border-radius:6px;background:#DFCFB4;border:1px solid #C6B18F;"></div>
                            </button>
                        @endif
                    </div>
                </div>

                <!-- Informasi & Form Pembelian Kanan -->
                <div>
                    <div class="product-title-row">
                        <span class="cat-pill {{ in_array($product['category'], ['Kreasi Jadi', 'kreasi_jadi'], true) ? 'blue' : '' }}">{{ \Illuminate\Support\Str::headline($product['category']) }}</span>
                        <h1 class="product-title">{{ $product['name'] }}</h1>
                    </div>

                    <div class="stats-row">
                        <a href="{{ route('products.reviews', $product['id']) }}" class="rating-group">
                            <span class="rating-score">{{ number_format($product['rating'], 1) }}</span>
                            <span class="stars">&#9733;&#9733;&#9733;&#9733;&#9733;</span>
                        </a>
                        <span class="stat-divider"></span>
                        <a href="{{ route('products.reviews', $product['id']) }}"><strong>{{ $product['review_count'] }}</strong> Penilaian</a>
                        <span class="stat-divider"></span>
                        <span><strong>{{ $product['sold'] }}</strong> Terjual</span>
                    </div>

                    <div class="price-banner">
                        <div class="price-amount">Rp {{ number_format($product['price'], 0, ',', '.') }}</div>
                        @if ($product['discount_percent'] > 0)
                            <span class="discount-pill">Diskon {{ $product['discount_percent'] }}% min. beli {{ $product['discount_min_qty'] }} unit</span>
                        @endif
                    </div>

                    <form action="{{ route('cart.add', $product['id']) }}" method="POST" id="purchaseForm">
                        @csrf
                        <input type="hidden" name="packaging" id="inputPackaging" value="wadah_sendiri">
                        <input type="hidden" name="payment_method" id="inputPayment" value="qris">
                        <input type="hidden" name="action_type" id="inputActionType" value="cart">

                        <div class="option-row">
                            <span class="option-label">Jenis Limbah</span>
                            <span class="option-value-text">{{ $product['waste_type'] }}</span>
                        </div>

                        <div class="option-row">
                            <span class="option-label">Opsi Kemasan</span>
                            <div class="pill-group" id="packagingOptions">
                                <button type="button" class="option-pill active" data-value="wadah_sendiri" data-fee="0">
                                    Ambil / Wadah Sendiri <span>· Rp 0</span>
                                </button>
                                <button type="button" class="option-pill" data-value="kardus_daur_ulang" data-fee="2000">
                                    Kardus Daur Ulang <span>· +Rp 2.000</span>
                                </button>
                            </div>
                        </div>

                        <div class="option-row">
                            <span class="option-label">Pembayaran</span>
                            <div class="pill-group" id="paymentOptions">
                                <button type="button" class="option-pill active" data-value="qris">QRIS</button>
                                <button type="button" class="option-pill" data-value="transfer">Transfer Bank</button>
                                <button type="button" class="option-pill" data-value="cod">Tunai (COD)</button>
                            </div>
                        </div>

                        <div class="option-row">
                            <span class="option-label">Kuantitas</span>
                            <div class="qty-wrap">
                                <div class="qty-stepper">
                                    <button type="button" class="qty-btn" id="qtyMinus" aria-label="Kurangi">&minus;</button>
                                    <input type="number" class="qty-input" id="qtyInput" name="qty" value="1" min="1" max="{{ max(1, $product['stock']) }}">
                                    <button type="button" class="qty-btn" id="qtyPlus" aria-label="Tambah">+</button>
                                </div>
                                <span class="stock-note">Tersedia <strong>{{ $product['stock'] }}</strong> unit</span>
                            </div>
                        </div>

                        <div class="option-row total-row">
                            <span class="option-label">Total Bayar</span>
                            <div>
                                <span class="total-price" id="totalDisplay">Rp {{ number_format($product['price'], 0, ',', '.') }}</span>
                                <span class="total-breakdown" id="breakdownDisplay">(Subtotal Rp {{ number_format($product['price'], 0, ',', '.') }} · Kemasan Rp 0)</span>
                            </div>
                        </div>

                        <div class="cta-row">
                            <button type="submit" class="btn-cta btn-cart" onclick="document.getElementById('inputActionType').value='cart'">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="9" cy="20" r="1.5"/>
                                    <circle cx="18" cy="20" r="1.5"/>
                                    <path d="M2 3h3l2.5 12.5a2 2 0 0 0 2 1.5h8.8a2 2 0 0 0 1.9-1.4L22 7H6"/>
                                </svg>
                                Masukkan Keranjang
                            </button>
                            <button type="submit" class="btn-cta btn-buy" onclick="document.getElementById('inputActionType').value='buy'">
                                Beli Sekarang
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </section>

        <!-- Kartu Toko / Penjual -->
        <section class="card seller-card">
            <div class="seller-left">
                <div class="seller-avatar">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor">
                        <circle cx="12" cy="8" r="4"/>
                        <path d="M4 20c0-4 3.6-6.5 8-6.5s8 2.5 8 6.5"/>
                    </svg>
                </div>
                <div class="seller-meta">
                    <strong>{{ $product['seller_name'] }}</strong>
                    <span>{{ $product['seller_subtitle'] }}</span>
                </div>
            </div>

            <div class="seller-stats">
                <div class="seller-stat">
                    <small>Penilaian</small>
                    <strong>{{ number_format($product['rating'], 1) }} / 5.0</strong>
                </div>
                <span class="seller-divider"></span>
                <div class="seller-stat">
                    <small>Terjual</small>
                    <strong>{{ $product['sold'] }}</strong>
                </div>
                <span class="seller-divider"></span>
                <div class="seller-stat">
                    <small>Stok Saat Ini</small>
                    <strong>{{ $product['stock'] }} unit</strong>
                </div>
            </div>
        </section>

        <!-- Spesifikasi & Deskripsi Produk -->
        <section class="card">
            <h2 class="card-heading">Spesifikasi &amp; Deskripsi Produk</h2>

            <div class="spec-grid">
                <div class="spec-item">
                    <span>Kategori</span>
                    <strong>{{ \Illuminate\Support\Str::headline($product['category']) }}</strong>
                </div>
                <div class="spec-item">
                    <span>Jenis Limbah</span>
                    <strong>{{ $product['waste_type'] }}</strong>
                </div>
                <div class="spec-item">
                    <span>Stok</span>
                    <strong>{{ $product['stock'] }} unit</strong>
                </div>
                <div class="spec-item">
                    <span>Penjual</span>
                    <strong>{{ $product['seller_name'] }}</strong>
                </div>
            </div>

            <div class="desc-heading">Deskripsi</div>
            <p class="desc-text">{{ $product['description'] }}</p>
        </section>

        <!-- Penilaian Produk -->
        <section class="card" id="penilaian-produk">
            <div class="card-heading card-heading-row">
                <h2>Penilaian Produk ({{ count($product['reviews']) }})</h2>
                <a href="{{ route('products.reviews', $product['id']) }}" class="see-all-link">
                    Lihat Semua &amp; Tulis Ulasan &rsaquo;
                </a>
            </div>

            <div class="review-summary">
                <span class="review-score-big"><strong>{{ number_format($product['rating'], 1) }}</strong> dari 5</span>
                <span class="stars" style="font-size: 16px;">&#9733;&#9733;&#9733;&#9733;&#9733;</span>
                <span style="font-size: 12px; color: var(--rk-muted);">Berdasarkan {{ $product['review_count'] }} penilaian</span>
            </div>

            @forelse ($product['reviews'] as $review)
                <div class="review-item">
                    <div class="review-avatar">{{ strtoupper(substr($review['user'], 0, 1)) }}</div>
                    <div class="review-body">
                        <strong>{{ $review['user'] }}</strong>
                        <span class="stars">{{ str_repeat('★', (int) $review['rating']) }}</span>
                        <p>{{ $review['comment'] }}</p>
                    </div>
                </div>
            @empty
                <p class="desc-text">Belum ada ulasan untuk produk ini.</p>
            @endforelse
        </section>

        <!-- Produk Lainnya -->
        <div class="section-top-bar">
            <h2>Produk Lainnya</h2>
            <a href="{{ route('home') }}" class="see-all-link">Lihat Semua &rsaquo;</a>
        </div>

        <section class="related-grid">
            @foreach ($relatedProducts as $item)
                <a href="{{ route('products.show', $item['id']) }}" class="product-card">
                    <div class="pc-thumb bg-{{ $item['art'] }}">
                        @if (!empty($item['gallery']))
                            <img src="{{ $item['gallery'][0] }}" alt="{{ $item['name'] }}">
                        @else
                            @switch($item['art'])
                                @case('tote')
                                    <svg width="120" height="120" viewBox="0 0 220 220" fill="none">
                                        <path d="M84 82C84 48 136 48 136 82" stroke="#184C63" stroke-width="11" stroke-linecap="round"/>
                                        <rect x="52" y="76" width="116" height="106" rx="10" fill="#184C63"/>
                                        <rect x="52" y="76" width="58" height="36" fill="#4BA58A"/>
                                        <rect x="110" y="76" width="58" height="36" fill="#0E3449"/>
                                        <rect x="52" y="112" width="38" height="36" fill="#1D6673"/>
                                        <rect x="90" y="112" width="40" height="36" fill="#287B7D"/>
                                        <rect x="130" y="112" width="38" height="36" fill="#123C54"/>
                                        <rect x="52" y="148" width="58" height="34" fill="#63B49B"/>
                                        <rect x="110" y="148" width="58" height="34" fill="#236478"/>
                                    </svg>
                                    @break
                                @case('pot')
                                    <svg width="145" height="115" viewBox="0 0 240 180" fill="none">
                                        <rect x="28" y="34" width="184" height="112" rx="14" fill="#FFFFFF" stroke="#0B4567" stroke-width="3"/>
                                        <polygon points="56,64 90,56 72,88" fill="#50B184"/>
                                        <polygon points="104,68 134,58 118,88" fill="#144F6B"/>
                                        <polygon points="148,58 178,76 154,84" fill="#0E3F5B"/>
                                        <polygon points="122,94 150,104 128,128" fill="#E39B1D"/>
                                    </svg>
                                    @break
                                @case('lamp')
                                    <svg width="135" height="135" viewBox="0 0 220 220" fill="none">
                                        <circle cx="110" cy="116" r="68" fill="#3B545A"/>
                                        <rect x="96" y="42" width="28" height="18" rx="4" fill="#C49A52"/>
                                        <rect x="86" y="88" width="48" height="58" rx="12" fill="#3E6254" stroke="#E0E9DE" stroke-width="2"/>
                                        <circle cx="102" cy="114" r="3" fill="#FFE071"/>
                                        <circle cx="118" cy="108" r="2.8" fill="#FFE071"/>
                                        <circle cx="112" cy="126" r="3.2" fill="#FFE071"/>
                                        <circle cx="104" cy="134" r="2.2" fill="#FFE071"/>
                                    </svg>
                                    @break
                                @default
                                    <svg width="120" height="120" viewBox="0 0 240 240" fill="none">
                                        <rect x="64" y="48" width="128" height="136" rx="8" fill="#FAF5EB" stroke="#D5C7AE" stroke-width="2"/>
                                        <path d="M140 104C125 104 114 113 114 128C114 129.5 115.2 130.7 116.7 130.7C131 129 140 118 140 104Z" fill="#70C79E"/>
                                    </svg>
                            @endswitch
                        @endif
                    </div>
                    <div class="pc-body">
                        <div class="pc-meta">
                            <span>{{ $item['seller_name'] }}</span>
                            <span class="pc-rating"><span class="star">&#9733;</span> {{ number_format($item['rating'], 1) }} &middot; {{ $item['sold'] }} terjual</span>
                        </div>
                        <div class="pc-title">{{ $item['name'] }}</div>
                        <div class="pc-footer">
                            <span class="pc-price">Rp {{ number_format($item['price'], 0, ',', '.') }}</span>
                            <span class="cat-pill {{ in_array($item['category'], ['Kreasi Jadi', 'kreasi_jadi'], true) ? 'blue' : '' }}">{{ \Illuminate\Support\Str::headline($item['category']) }}</span>
                        </div>
                    </div>
                </a>
            @endforeach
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

    <script>
        const unitPrice = {{ (int) $product['price'] }};
        const maxStock = {{ max(1, (int) $product['stock']) }};
        const discountPercent = {{ (int) $product['discount_percent'] }};
        const discountMinQty = {{ (int) $product['discount_min_qty'] }};

        let packagingFee = 0;

        const qtyInput = document.getElementById('qtyInput');
        const qtyMinus = document.getElementById('qtyMinus');
        const qtyPlus = document.getElementById('qtyPlus');
        const totalDisplay = document.getElementById('totalDisplay');
        const breakdownDisplay = document.getElementById('breakdownDisplay');

        const formatRp = (num) => 'Rp ' + Number(num).toLocaleString('id-ID');

        const updateTotal = () => {
            let qty = parseInt(qtyInput.value, 10);
            if (isNaN(qty) || qty < 1) qty = 1;
            if (qty > maxStock) qty = maxStock;
            qtyInput.value = qty;

            const subtotal = unitPrice * qty;
            const discount = (discountPercent > 0 && qty >= discountMinQty)
                ? Math.round(subtotal * (discountPercent / 100))
                : 0;
            const total = subtotal - discount + packagingFee;

            totalDisplay.textContent = formatRp(total);
            breakdownDisplay.textContent = discount > 0
                ? `(Subtotal ${formatRp(subtotal)} − Diskon ${formatRp(discount)} · Kemasan ${formatRp(packagingFee)})`
                : `(Subtotal ${formatRp(subtotal)} · Kemasan ${formatRp(packagingFee)})`;
        };

        qtyMinus?.addEventListener('click', () => {
            qtyInput.value = Math.max(1, (parseInt(qtyInput.value, 10) || 1) - 1);
            updateTotal();
        });

        qtyPlus?.addEventListener('click', () => {
            qtyInput.value = Math.min(maxStock, (parseInt(qtyInput.value, 10) || 1) + 1);
            updateTotal();
        });

        qtyInput?.addEventListener('input', updateTotal);

        // Toggle Opsi Kemasan
        document.querySelectorAll('#packagingOptions .option-pill').forEach((btn) => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('#packagingOptions .option-pill').forEach((b) => b.classList.remove('active'));
                btn.classList.add('active');
                packagingFee = parseInt(btn.dataset.fee, 10) || 0;
                document.getElementById('inputPackaging').value = btn.dataset.value;
                updateTotal();
            });
        });

        // Toggle Metode Pembayaran
        document.querySelectorAll('#paymentOptions .option-pill').forEach((btn) => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('#paymentOptions .option-pill').forEach((b) => b.classList.remove('active'));
                btn.classList.add('active');
                document.getElementById('inputPayment').value = btn.dataset.value;
            });
        });

        // Thumbnail Galeri
        const mainPreview = document.getElementById('mainPreview');
        const mainPreviewImg = document.getElementById('mainPreviewImg');
        document.querySelectorAll('.thumb-btn').forEach((btn) => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.thumb-btn').forEach((b) => b.classList.remove('active'));
                btn.classList.add('active');
                if (btn.dataset.img && mainPreviewImg) {
                    mainPreviewImg.src = btn.dataset.img;
                } else if (btn.dataset.bg && mainPreview) {
                    mainPreview.style.backgroundColor = btn.dataset.bg;
                }
            });
        });
    </script>
</body>
</html>
