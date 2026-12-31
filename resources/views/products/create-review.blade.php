<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tulis Ulasan {{ $product['name'] }} — ReKarya</title>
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
            --rk-panel: #F5F9F7;
            --rk-teal: #16656E;
            --rk-teal-dark: #104E55;
            --rk-mint-soft: #E4F4EE;
            --rk-mint-tile: #E2F2EB;
            --rk-text-title: #0D4565;
            --rk-text: #1E3E4F;
            --rk-muted: #6C818D;
            --rk-gold: #F5B324;
            --rk-star-empty: #D3E0E5;
            --rk-amber-bg: #FDF4DD;
            --rk-amber-border: #F2DB9F;
            --rk-amber-text: #A56F11;
            --rk-danger: #B83D3D;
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
            position: relative;
        }

        .nav-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            min-width: 17px;
            height: 17px;
            border-radius: 999px;
            background: #4CC592;
            color: #08324C;
            font-size: 10px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 4px;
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
            max-width: 1280px;
            margin: 0 auto;
            padding: 24px 32px 40px;
        }

        /* Header Halaman */
        .page-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 14px;
            margin-bottom: 18px;
        }

        .page-head h1 {
            font-size: 21px;
            font-weight: 800;
            color: var(--rk-text-title);
            margin-bottom: 3px;
            letter-spacing: -0.3px;
        }

        .page-head p {
            font-size: 12.5px;
            color: #4D6A77;
        }

        .btn-back {
            font-size: 12.5px;
            font-weight: 700;
            color: var(--rk-text-title);
            background: #FFFFFF;
            border: 1px solid #C8DED4;
            border-radius: 10px;
            padding: 9px 16px;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            transition: all 0.15s;
        }

        .btn-back:hover {
            border-color: var(--rk-teal);
            background: #F4FAF7;
        }

        /* Alert */
        .alert {
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }

        .alert-success {
            background: #E6F6EE;
            border: 1px solid #B7E4CC;
            color: #145E40;
        }

        .alert-success a {
            color: var(--rk-teal-dark);
            text-decoration: underline;
            font-weight: 800;
        }

        .alert-danger {
            background: #FDECEC;
            border: 1px solid #F2C0C0;
            color: #962E2E;
        }

        /* Layout 2 Kolom */
        .review-grid {
            display: grid;
            grid-template-columns: 1fr 340px;
            gap: 20px;
            align-items: start;
        }

        .card {
            background: var(--rk-card);
            border: 1px solid var(--rk-border);
            border-radius: 16px;
            padding: 24px;
        }

        /* Product Info Strip */
        .product-strip {
            background: var(--rk-panel);
            border: 1px solid var(--rk-border-soft);
            border-radius: 14px;
            padding: 14px 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 14px;
            margin-bottom: 20px;
        }

        .ps-left {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .ps-thumb {
            width: 56px;
            height: 56px;
            border-radius: 12px;
            background: #DFF1E9;
            border: 1px solid #C6E3D6;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #2B8D6A;
            overflow: hidden;
            flex-shrink: 0;
        }

        .ps-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .ps-meta-top {
            font-size: 11px;
            color: var(--rk-muted);
            font-weight: 600;
            margin-bottom: 2px;
        }

        .ps-title {
            font-size: 14.5px;
            font-weight: 800;
            color: var(--rk-text-title);
            margin-bottom: 2px;
        }

        .ps-meta-bottom {
            font-size: 11.5px;
            color: #587280;
        }

        .status-badge {
            font-size: 11px;
            font-weight: 700;
            color: var(--rk-amber-text);
            background: var(--rk-amber-bg);
            border: 1px solid var(--rk-amber-border);
            padding: 5px 12px;
            border-radius: 999px;
            white-space: nowrap;
        }

        /* 3 Kartu Penilaian Bintang */
        .rating-cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
            margin-bottom: 20px;
        }

        .rating-box {
            background: var(--rk-panel);
            border: 1px solid var(--rk-border-soft);
            border-radius: 12px;
            padding: 14px 16px;
        }

        .rating-box-title {
            font-size: 12px;
            font-weight: 800;
            color: var(--rk-text-title);
            margin-bottom: 8px;
        }

        .star-picker {
            display: flex;
            align-items: center;
            gap: 3px;
            margin-bottom: 6px;
        }

        .star-btn {
            background: none;
            border: none;
            padding: 0;
            font-size: 22px;
            line-height: 1;
            color: var(--rk-star-empty);
            cursor: pointer;
            transition: transform 0.1s, color 0.1s;
        }

        .star-btn:hover {
            transform: scale(1.12);
        }

        .star-btn.active {
            color: var(--rk-gold);
        }

        .rating-caption {
            font-size: 11px;
            font-weight: 600;
            color: #56727E;
        }

        /* Form Sections */
        .form-section {
            margin-bottom: 20px;
        }

        .field-label {
            display: block;
            font-size: 12.5px;
            font-weight: 800;
            color: var(--rk-text-title);
            margin-bottom: 9px;
        }

        /* Quick Tag Chips */
        .tag-options {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .tag-check {
            cursor: pointer;
        }

        .tag-check input {
            display: none;
        }

        .tag-check span {
            display: inline-block;
            font-size: 11.5px;
            font-weight: 600;
            color: #355464;
            background: #FFFFFF;
            border: 1px solid #CFE0D8;
            padding: 7px 14px;
            border-radius: 999px;
            transition: all 0.15s;
        }

        .tag-check span:hover {
            border-color: var(--rk-teal);
        }

        .tag-check input:checked + span {
            background: var(--rk-mint-soft);
            border-color: var(--rk-teal);
            color: var(--rk-teal-dark);
            font-weight: 700;
        }

        /* Textarea */
        .form-textarea {
            width: 100%;
            min-height: 118px;
            resize: vertical;
            border: 1px solid #CBE0D6;
            border-radius: 12px;
            padding: 13px 15px;
            font-family: inherit;
            font-size: 13px;
            line-height: 1.55;
            color: var(--rk-text);
            outline: none;
            transition: border-color 0.15s, box-shadow 0.15s;
        }

        .form-textarea:focus {
            border-color: var(--rk-teal);
            box-shadow: 0 0 0 3px rgba(22, 101, 110, 0.1);
        }

        .textarea-foot {
            display: flex;
            justify-content: flex-end;
            font-size: 11px;
            color: var(--rk-muted);
            margin-top: 5px;
        }

        /* Upload Area */
        .upload-row {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .upload-box {
            width: 148px;
            height: 82px;
            border: 1.5px dashed #A8C9BA;
            border-radius: 12px;
            background: #FAFDFB;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 6px;
            cursor: pointer;
            text-align: center;
            padding: 8px 10px;
            transition: border-color 0.15s, background-color 0.15s;
        }

        .upload-box:hover {
            border-color: var(--rk-teal);
            background: #F1F9F5;
        }

        .upload-box input {
            display: none;
        }

        .upload-box span {
            font-size: 11px;
            font-weight: 700;
            color: var(--rk-text-title);
            line-height: 1.25;
        }

        .upload-hint {
            flex: 1;
            min-width: 190px;
            font-size: 11.5px;
            line-height: 1.5;
            color: #67808C;
        }

        .media-previews {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 12px;
        }

        .preview-tile {
            position: relative;
            width: 82px;
            height: 82px;
            border-radius: 10px;
            border: 1px solid var(--rk-border);
            overflow: hidden;
            background: #F0F5F3;
        }

        .preview-tile img,
        .preview-tile video {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .preview-remove {
            position: absolute;
            top: 4px;
            right: 4px;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            border: none;
            background: rgba(184, 61, 61, 0.92);
            color: #FFFFFF;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .field-error {
            font-size: 11.5px;
            color: var(--rk-danger);
            font-weight: 600;
            margin-top: 5px;
        }

        /* Divider & Actions */
        .form-footer {
            margin-top: 24px;
            padding-top: 18px;
            border-top: 1px solid var(--rk-border-soft);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 14px;
        }

        .anon-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            color: #46606E;
            font-weight: 500;
            cursor: pointer;
        }

        .anon-label input {
            width: 15px;
            height: 15px;
            accent-color: var(--rk-teal);
        }

        .btn-group {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn {
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            height: 40px;
            padding: 0 22px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.15s;
        }

        .btn-outline {
            background: #FFFFFF;
            border: 1px solid #C8DDD4;
            color: var(--rk-text-title);
        }

        .btn-outline:hover {
            background: #F4FAF7;
            border-color: var(--rk-teal);
        }

        .btn-primary {
            background: var(--rk-teal);
            border: 1px solid var(--rk-teal);
            color: #FFFFFF;
            padding: 0 26px;
        }

        .btn-primary:hover {
            background: var(--rk-teal-dark);
        }

        /* Sidebar Kanan */
        .sidebar-stack {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .eco-card {
            padding: 18px 20px;
            display: flex;
            align-items: flex-start;
            gap: 13px;
        }

        .eco-icon {
            width: 42px;
            height: 42px;
            border-radius: 11px;
            background: var(--rk-mint-soft);
            color: var(--rk-teal);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .eco-card h3 {
            font-size: 13.5px;
            font-weight: 800;
            color: var(--rk-text-title);
            margin-bottom: 3px;
        }

        .eco-card p {
            font-size: 11.5px;
            line-height: 1.45;
            color: var(--rk-muted);
        }

        .history-card {
            padding: 20px;
        }

        .history-card h2 {
            font-size: 14px;
            font-weight: 800;
            color: var(--rk-text-title);
            margin-bottom: 12px;
        }

        .sample-note {
            font-size: 10.5px;
            line-height: 1.4;
            color: #56737F;
            background: var(--rk-panel);
            border: 1px dashed #B9D4C9;
            border-radius: 8px;
            padding: 7px 10px;
            margin-bottom: 12px;
        }

        .history-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-bottom: 18px;
        }

        .history-item {
            background: var(--rk-panel);
            border: 1px solid var(--rk-border-soft);
            border-radius: 12px;
            padding: 12px 14px;
        }

        .hi-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 3px;
        }

        .hi-title {
            font-size: 12px;
            font-weight: 800;
            color: var(--rk-text-title);
            line-height: 1.3;
        }

        .hi-stars {
            font-size: 10.5px;
            letter-spacing: 0.5px;
            white-space: nowrap;
        }

        .hi-stars .on { color: var(--rk-gold); }
        .hi-stars .off { color: var(--rk-star-empty); }

        .hi-meta {
            font-size: 10.5px;
            font-weight: 600;
            color: var(--rk-teal);
            margin-bottom: 5px;
        }

        .hi-comment {
            font-size: 11px;
            line-height: 1.45;
            color: #4D6673;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .stat-tiles {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }

        .stat-tile {
            background: var(--rk-mint-tile);
            border: 1px solid #CAE5D8;
            border-radius: 12px;
            padding: 14px 10px;
            text-align: center;
        }

        .stat-tile strong {
            display: block;
            font-size: 19px;
            font-weight: 800;
            color: var(--rk-text-title);
            line-height: 1.1;
            margin-bottom: 4px;
        }

        .stat-tile span {
            font-size: 11px;
            font-weight: 600;
            color: #496B74;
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
        @media (max-width: 1024px) {
            .review-grid {
                grid-template-columns: 1fr;
            }
            .page-wrapper {
                padding: 20px;
            }
        }

        @media (max-width: 720px) {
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
            .rating-cards {
                grid-template-columns: 1fr;
            }
            .upload-box {
                flex: 1;
                min-width: 130px;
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
            <a href="{{ route('account.index') }}" class="nav-user-pill">
                <span class="nav-user-avatar">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor">
                        <circle cx="12" cy="8" r="4"/>
                        <path d="M4 20c0-4 3.6-6.5 8-6.5s8 2.5 8 6.5"/>
                    </svg>
                </span>
                <span>Akun</span>
            </a>
        </div>
    </header>

    <main class="page-wrapper">

        <!-- Judul Halaman -->
        <div class="page-head">
            <div>
                <h1>Tulis Ulasan Produk</h1>
                <p>Bagikan pengalaman Anda untuk membantu pembeli lain dan meningkatkan kualitas produk daur ulang.</p>
            </div>
            <a href="{{ route('orders.index') }}" class="btn-back">&larr; Kembali ke Riwayat Pesanan</a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                <span>{{ session('success') }}</span>
                <a href="{{ route('products.reviews', $product['id']) }}">Lihat semua ulasan &rarr;</a>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <span>Mohon periksa kembali isian ulasan: {{ $errors->first() }}</span>
            </div>
        @endif

        <div class="review-grid">

            <!-- Kolom Kiri: Form Ulasan -->
            <section class="card">
                <form action="{{ route('products.reviews.store', $product['id']) }}" method="POST" enctype="multipart/form-data" id="writeReviewForm">
                    @csrf

                    <!-- Ringkasan Produk -->
                    <div class="product-strip">
                        <div class="ps-left">
                            <div class="ps-thumb">
                                @if (!empty($product['image']))
                                    <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}">
                                @else
                                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m21 8-9-5-9 5v8l9 5 9-5Z"/>
                                        <path d="m3 8 9 5 9-5"/>
                                        <path d="M12 13v8"/>
                                    </svg>
                                @endif
                            </div>
                            <div>
                                <div class="ps-meta-top">Order #{{ $orderCode }} &middot; {{ $product['seller_name'] }}</div>
                                <div class="ps-title">{{ $product['name'] }}</div>
                                <div class="ps-meta-bottom">{{ $product['category'] }} &middot; Rp {{ number_format($product['price'], 0, ',', '.') }}</div>
                            </div>
                        </div>
                        <span class="status-badge">Belum Dinilai</span>
                    </div>

                    <!-- 3 Kartu Rating -->
                    <div class="rating-cards">
                        <div class="rating-box" data-rating-group="quality">
                            <div class="rating-box-title">Kualitas Produk</div>
                            <div class="star-picker">
                                @for ($i = 1; $i <= 5; $i++)
                                    <button type="button" class="star-btn" data-value="{{ $i }}" aria-label="Kualitas {{ $i }} bintang">&#9733;</button>
                                @endfor
                            </div>
                            <div class="rating-caption">Sangat Memuaskan</div>
                            <input type="hidden" name="rating_quality" value="{{ old('rating_quality', 5) }}">
                        </div>

                        <div class="rating-box" data-rating-group="packaging">
                            <div class="rating-box-title">Kemasan Ramah Lingkungan</div>
                            <div class="star-picker">
                                @for ($i = 1; $i <= 5; $i++)
                                    <button type="button" class="star-btn" data-value="{{ $i }}" aria-label="Kemasan {{ $i }} bintang">&#9733;</button>
                                @endfor
                            </div>
                            <div class="rating-caption">Sangat Rapi &amp; Eco</div>
                            <input type="hidden" name="rating_packaging" value="{{ old('rating_packaging', 4) }}">
                        </div>

                        <div class="rating-box" data-rating-group="shipping">
                            <div class="rating-box-title">Kecepatan Pengiriman</div>
                            <div class="star-picker">
                                @for ($i = 1; $i <= 5; $i++)
                                    <button type="button" class="star-btn" data-value="{{ $i }}" aria-label="Pengiriman {{ $i }} bintang">&#9733;</button>
                                @endfor
                            </div>
                            <div class="rating-caption">Sangat Cepat</div>
                            <input type="hidden" name="rating_shipping" value="{{ old('rating_shipping', 5) }}">
                        </div>
                    </div>

                    <!-- Tag Cepat -->
                    <div class="form-section">
                        <label class="field-label">Alasan Memberi Rating</label>
                        <div class="tag-options">
                            @foreach ($availableTags as $tag)
                                <label class="tag-check">
                                    <input type="checkbox" name="tags[]" value="{{ $tag }}" {{ in_array($tag, old('tags', []), true) ? 'checked' : '' }}>
                                    <span>{{ $tag }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Ceritakan Pengalaman -->
                    <div class="form-section">
                        <label for="commentInput" class="field-label">Ceritakan Pengalaman Anda</label>
                        <textarea
                            id="commentInput"
                            name="comment"
                            class="form-textarea"
                            maxlength="1000"
                            placeholder="Ceritakan kualitas produk, kebersihan bahan olahan, kemasan ramah lingkungan, atau kecepatan pengiriman..."
                            required>{{ old('comment') }}</textarea>
                        <div class="textarea-foot"><span id="charCount">0</span> / 1000 karakter</div>
                        @error('comment')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Unggah Foto & Video -->
                    <div class="form-section" style="margin-bottom: 0;">
                        <label class="field-label">Tambahkan Foto / Video (Opsional)</label>
                        <div class="upload-row">
                            <label class="upload-box">
                                <input type="file" name="photos[]" id="photosInput" accept="image/png,image/jpeg,image/webp" multiple>
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#16656E" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="5" width="18" height="14" rx="2"/>
                                    <circle cx="8.5" cy="10" r="1.5"/>
                                    <path d="m21 15-5-5L5 21"/>
                                </svg>
                                <span>Tambah Foto</span>
                            </label>

                            <label class="upload-box">
                                <input type="file" name="video" id="videoInput" accept="video/mp4,video/webm,video/quicktime">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#16656E" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="2.5" y="6" width="14" height="12" rx="2"/>
                                    <path d="m16.5 10 5-3v10l-5-3Z"/>
                                </svg>
                                <span>Tambah Video (maks. 30 detik)</span>
                            </label>

                            <div class="upload-hint">
                                Unggah foto (maks. 5 file, 2 MB/foto) atau video produk (maks. 30 detik, 20 MB) untuk membantu pembeli lain dan dapatkan poin eco ekstra.
                            </div>
                        </div>

                        <div class="media-previews" id="mediaPreviews"></div>
                        <div class="field-error" id="mediaClientError" style="display: none;"></div>
                        @error('photos')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                        @error('photos.*')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                        @error('video')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Footer Form -->
                    <div class="form-footer">
                        <label class="anon-label">
                            <input type="checkbox" name="is_anonymous" value="1" {{ old('is_anonymous') ? 'checked' : '' }}>
                            <span>Tampilkan nama sebagai anonim ({{ $maskedUserName }})</span>
                        </label>

                        <div class="btn-group">
                            <a href="{{ route('products.show', $product['id']) }}" class="btn btn-outline">Batal</a>
                            <button type="submit" class="btn btn-primary">Kirim Ulasan</button>
                        </div>
                    </div>
                </form>
            </section>

            <!-- Kolom Kanan: Sidebar -->
            <aside class="sidebar-stack">
                <div class="card eco-card">
                    <div class="eco-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 5c-7 0-12 3.5-13 11 0 1 .9 2 2 2 7.5-1 11-6 11-13Z"/>
                            <path d="M6 18c3-3.5 6-6 10-9"/>
                        </svg>
                    </div>
                    <div>
                        <h3>Dapatkan +50 Poin Eco</h3>
                        <p>Sertakan foto atau video pada ulasan untuk meraih +50 Poin Eco (ulasan teks tetap mendapat +20 Poin Eco).</p>
                    </div>
                </div>

                <div class="card history-card">
                    <h2>Ulasan Terbaru Anda</h2>

                    @if ($usingSampleHistory)
                        <div class="sample-note">
                            Contoh tampilan riwayat ulasan. Daftar ini otomatis terganti dengan ulasan Anda setelah dikirim.
                        </div>
                    @endif

                    <div class="history-list">
                        @foreach ($userHistory as $item)
                            <div class="history-item">
                                <div class="hi-top">
                                    <div class="hi-title">{{ $item['product_name'] }}</div>
                                    <div class="hi-stars">
                                        @for ($s = 1; $s <= 5; $s++)
                                            <span class="{{ $s <= $item['rating'] ? 'on' : 'off' }}">&#9733;</span>
                                        @endfor
                                    </div>
                                </div>
                                <div class="hi-meta">{{ $item['date_label'] }} &middot; {{ $item['tag_label'] }}</div>
                                <p class="hi-comment">{{ $item['comment'] }}</p>
                            </div>
                        @endforeach
                    </div>

                    <div class="stat-tiles">
                        <div class="stat-tile">
                            <strong>{{ $userReviewCount }}</strong>
                            <span>Total Ulasan</span>
                        </div>
                        <div class="stat-tile">
                            <strong>{{ $userReviewCount > 0 ? number_format($userAvgRating, 1) : '0.0' }}</strong>
                            <span>Rata-rata Rating</span>
                        </div>
                    </div>
                </div>
            </aside>

        </div>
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
        // Label untuk tiap kategori rating bintang
        const ratingCaptions = {
            quality: {
                1: 'Sangat Buruk',
                2: 'Kurang Baik',
                3: 'Cukup Baik',
                4: 'Memuaskan',
                5: 'Sangat Memuaskan'
            },
            packaging: {
                1: 'Kurang Aman',
                2: 'Perlu Ditingkatkan',
                3: 'Cukup Rapi',
                4: 'Baik & Rapi',
                5: 'Sangat Rapi & Eco'
            },
            shipping: {
                1: 'Sangat Lambat',
                2: 'Lambat',
                3: 'Cukup Cepat',
                4: 'Cepat',
                5: 'Sangat Cepat'
            }
        };

        document.querySelectorAll('[data-rating-group]').forEach((box) => {
            const group = box.dataset.ratingGroup;
            const input = box.querySelector('input[type="hidden"]');
            const caption = box.querySelector('.rating-caption');
            const buttons = box.querySelectorAll('.star-btn');

            const paint = (val) => {
                buttons.forEach((btn) => {
                    btn.classList.toggle('active', Number(btn.dataset.value) <= val);
                });
                caption.textContent = ratingCaptions[group]?.[val] || '';
            };

            paint(Number(input.value) || 5);

            buttons.forEach((btn) => {
                btn.addEventListener('mouseenter', () => paint(Number(btn.dataset.value)));
                btn.addEventListener('mouseleave', () => paint(Number(input.value) || 5));
                btn.addEventListener('click', () => {
                    input.value = btn.dataset.value;
                    paint(Number(btn.dataset.value));
                });
            });
        });

        // Penghitung karakter komentar
        const commentInput = document.getElementById('commentInput');
        const charCount = document.getElementById('charCount');
        if (commentInput && charCount) {
            const updateCount = () => { charCount.textContent = commentInput.value.length; };
            commentInput.addEventListener('input', updateCount);
            updateCount();
        }

        // Pratinjau multi-foto & video dengan batas durasi 30 detik
        const photosInput = document.getElementById('photosInput');
        const videoInput = document.getElementById('videoInput');
        const mediaPreviews = document.getElementById('mediaPreviews');
        const mediaError = document.getElementById('mediaClientError');

        let photoFiles = [];
        let videoPreviewUrl = null;

        const showMediaError = (msg) => {
            mediaError.textContent = msg;
            mediaError.style.display = msg ? 'block' : 'none';
        };

        const syncPhotoInput = () => {
            const dt = new DataTransfer();
            photoFiles.forEach((file) => dt.items.add(file));
            photosInput.files = dt.files;
        };

        const renderPreviews = () => {
            mediaPreviews.innerHTML = '';

            photoFiles.forEach((file, index) => {
                const tile = document.createElement('div');
                tile.className = 'preview-tile';

                const img = document.createElement('img');
                img.alt = file.name;
                const url = URL.createObjectURL(file);
                img.src = url;
                img.onload = () => URL.revokeObjectURL(url);

                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'preview-remove';
                btn.innerHTML = '&times;';
                btn.setAttribute('aria-label', 'Hapus foto');
                btn.addEventListener('click', () => {
                    photoFiles.splice(index, 1);
                    syncPhotoInput();
                    renderPreviews();
                });

                tile.appendChild(img);
                tile.appendChild(btn);
                mediaPreviews.appendChild(tile);
            });

            if (videoInput.files?.[0] && videoPreviewUrl) {
                const tile = document.createElement('div');
                tile.className = 'preview-tile';

                const vid = document.createElement('video');
                vid.src = videoPreviewUrl;
                vid.muted = true;
                vid.playsInline = true;

                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'preview-remove';
                btn.innerHTML = '&times;';
                btn.setAttribute('aria-label', 'Hapus video');
                btn.addEventListener('click', () => {
                    videoInput.value = '';
                    URL.revokeObjectURL(videoPreviewUrl);
                    videoPreviewUrl = null;
                    renderPreviews();
                });

                tile.appendChild(vid);
                tile.appendChild(btn);
                mediaPreviews.appendChild(tile);
            }
        };

        photosInput?.addEventListener('change', () => {
            showMediaError('');
            const incoming = Array.from(photosInput.files || []);
            for (const file of incoming) {
                if (photoFiles.length >= 5) {
                    showMediaError('Maksimal 5 foto yang dapat diunggah.');
                    break;
                }
                if (file.size > 2 * 1024 * 1024) {
                    showMediaError(`Ukuran foto "${file.name}" melebihi 2 MB.`);
                    continue;
                }
                photoFiles.push(file);
            }
            syncPhotoInput();
            renderPreviews();
        });

        videoInput?.addEventListener('change', () => {
            showMediaError('');
            const file = videoInput.files?.[0];
            if (!file) return;

            if (file.size > 20 * 1024 * 1024) {
                showMediaError('Ukuran video maksimal 20 MB.');
                videoInput.value = '';
                return;
            }

            if (videoPreviewUrl) {
                URL.revokeObjectURL(videoPreviewUrl);
                videoPreviewUrl = null;
            }

            const tempUrl = URL.createObjectURL(file);
            const probe = document.createElement('video');
            probe.preload = 'metadata';
            probe.onloadedmetadata = () => {
                if (probe.duration > 30.9) {
                    URL.revokeObjectURL(tempUrl);
                    videoInput.value = '';
                    showMediaError('Durasi video maksimal 30 detik.');
                    renderPreviews();
                    return;
                }
                videoPreviewUrl = tempUrl;
                renderPreviews();
            };
            probe.onerror = () => {
                URL.revokeObjectURL(tempUrl);
                videoInput.value = '';
                showMediaError('Format video tidak dapat dibaca.');
            };
            probe.src = tempUrl;
        });
    </script>
</body>
</html>
