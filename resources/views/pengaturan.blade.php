<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Akun — ReKarya</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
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
            --rk-green: #48B385;
            --rk-text-title: #0D4565;
            --rk-text: #1B3B4B;
            --rk-muted: #6C818D;
            --rk-blue-soft: #E8F1F8;
            --rk-amber-soft: #FEF6E0;
            --rk-amber: #C99A2E;
            --rk-danger: #C94A4A;
            --rk-danger-border: #EBC0C0;
            --rk-toggle-off: #CBD6DD;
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
            padding: 0 36px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .brand {
            display: flex;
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
        }

        .brand-text {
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

        .search-bar input::placeholder {
            color: #7D919C;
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
            transition: background 0.15s;
        }

        .search-btn:hover {
            background: var(--rk-teal-dark);
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }

        .nav-icon-btn {
            position: relative;
            width: 38px;
            height: 38px;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            background: rgba(255, 255, 255, 0.08);
            color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .nav-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #4EC492;
            color: #06324A;
            font-size: 10px;
            font-weight: 800;
            min-width: 17px;
            height: 17px;
            border-radius: 999px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 4px;
        }

        .nav-user-pill {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px 4px 4px;
            border-radius: 999px;
            border: 1px solid rgba(114, 214, 173, 0.55);
            background: rgba(255, 255, 255, 0.1);
            color: #FFFFFF;
            cursor: pointer;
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

        /* Layout Utama */
        .page-wrapper {
            flex: 1;
            width: 100%;
            max-width: 1280px;
            margin: 0 auto;
            padding: 26px 28px 34px;
            display: grid;
            grid-template-columns: 242px 1fr;
            gap: 22px;
            align-items: start;
        }

        /* Sidebar */
        .sidebar {
            background: var(--rk-card);
            border: 1px solid var(--rk-border);
            border-radius: 18px;
            padding: 20px 14px 16px;
            display: flex;
            flex-direction: column;
            min-height: 620px;
        }

        .sidebar-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 4px 10px 20px;
        }

        .profile-avatar {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            border: 2px solid #49B487;
            background: #EBF7F1;
            color: var(--rk-navy);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .profile-meta strong {
            display: block;
            font-size: 13.5px;
            font-weight: 700;
            color: var(--rk-text-title);
            line-height: 1.25;
        }

        .profile-meta a {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 11.5px;
            color: var(--rk-muted);
            margin-top: 2px;
        }

        .profile-meta a:hover {
            color: var(--rk-teal);
        }

        .sidebar-menu {
            display: flex;
            flex-direction: column;
            gap: 2px;
            flex: 1;
        }

        .menu-group-title {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 12px;
            font-size: 13px;
            font-weight: 700;
            color: var(--rk-text-title);
            border-radius: 10px;
        }

        .menu-group-title:hover {
            background: #F4FBF8;
        }

        .submenu {
            display: flex;
            flex-direction: column;
            gap: 2px;
            padding-left: 34px;
            margin-bottom: 6px;
        }

        .submenu a {
            padding: 7px 12px;
            font-size: 12.5px;
            color: #4A606D;
            border-radius: 8px;
            transition: background 0.15s, color 0.15s;
        }

        .submenu a:hover {
            background: #F1F8F5;
            color: var(--rk-text-title);
        }

        .submenu a.active {
            background: var(--rk-mint-soft);
            color: var(--rk-teal-dark);
            font-weight: 700;
        }

        .sidebar-logout {
            margin-top: 20px;
            padding: 12px 12px 4px;
            border-top: 1px solid var(--rk-border-soft);
        }

        .btn-sidebar-logout {
            width: 100%;
            border: none;
            background: transparent;
            color: var(--rk-danger);
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 6px 4px;
            cursor: pointer;
            border-radius: 8px;
        }

        .btn-sidebar-logout:hover {
            background: #FFF3F3;
        }

        /* Main Card */
        .main-card {
            background: var(--rk-card);
            border: 1px solid var(--rk-border);
            border-radius: 18px;
            padding: 24px 28px 26px;
        }

        .page-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 20px;
        }

        .page-header h1 {
            font-size: 21px;
            font-weight: 800;
            color: var(--rk-text-title);
            margin-bottom: 4px;
        }

        .page-header p {
            font-size: 12.5px;
            color: var(--rk-muted);
        }

        .updated-pill {
            background: var(--rk-mint-soft);
            color: var(--rk-teal);
            font-size: 11.5px;
            font-weight: 700;
            padding: 6px 14px;
            border-radius: 999px;
            white-space: nowrap;
        }

        /* Alerts */
        .alert {
            padding: 11px 15px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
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

        /* Summary Strip */
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
            margin-bottom: 18px;
        }

        .summary-card {
            border: 1px solid var(--rk-border-soft);
            border-radius: 12px;
            padding: 12px 14px;
            display: flex;
            align-items: center;
            gap: 12px;
            background: #FAFDFB;
        }

        .summary-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .summary-icon.mint {
            background: var(--rk-mint-soft);
            color: var(--rk-teal);
        }

        .summary-icon.blue {
            background: var(--rk-blue-soft);
            color: var(--rk-navy);
        }

        .summary-icon.amber {
            background: var(--rk-amber-soft);
            color: var(--rk-amber);
        }

        .summary-meta small {
            display: block;
            font-size: 11px;
            color: var(--rk-muted);
            margin-bottom: 2px;
        }

        .summary-meta strong {
            font-size: 13px;
            font-weight: 700;
            color: var(--rk-text-title);
        }

        /* Inner Sections */
        .two-col-grid {
            display: grid;
            grid-template-columns: 0.92fr 1.08fr;
            gap: 16px;
            margin-bottom: 16px;
        }

        .section-box {
            border: 1px solid var(--rk-border-soft);
            border-radius: 14px;
            padding: 18px 20px;
            background: #FFFFFF;
            margin-bottom: 16px;
        }

        .two-col-grid .section-box {
            margin-bottom: 0;
        }

        .section-title {
            font-size: 14px;
            font-weight: 800;
            color: var(--rk-text-title);
            margin-bottom: 14px;
        }

        /* Form Select */
        .form-group {
            margin-bottom: 14px;
        }

        .form-group:last-child {
            margin-bottom: 0;
        }

        .form-group label {
            display: block;
            font-size: 11.5px;
            color: var(--rk-muted);
            font-weight: 500;
            margin-bottom: 6px;
        }

        .form-select {
            width: 100%;
            height: 40px;
            border: 1px solid var(--rk-border);
            border-radius: 9px;
            padding: 0 34px 0 12px;
            font-family: inherit;
            font-size: 12.5px;
            font-weight: 700;
            color: var(--rk-text-title);
            background-color: #FFFFFF;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='none' stroke='%235B7380' stroke-width='2' stroke-linecap='round' stroke-linejoin='round' viewBox='0 0 24 24'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 10px center;
            appearance: none;
            cursor: pointer;
            transition: border-color 0.15s;
        }

        .form-select:focus {
            outline: none;
            border-color: var(--rk-teal);
            box-shadow: 0 0 0 3px rgba(22, 101, 110, 0.1);
        }

        /* Toggle Rows */
        .toggle-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .toggle-item {
            border: 1px solid var(--rk-border-soft);
            border-radius: 10px;
            padding: 12px 14px;
            background: #FBFDFC;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
        }

        .toggle-info strong {
            display: block;
            font-size: 12.5px;
            font-weight: 700;
            color: var(--rk-text-title);
            margin-bottom: 2px;
        }

        .toggle-info span {
            display: block;
            font-size: 11px;
            color: var(--rk-muted);
            line-height: 1.35;
        }

        /* Switch CSS */
        .switch {
            position: relative;
            display: inline-block;
            width: 42px;
            height: 24px;
            flex-shrink: 0;
        }

        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .slider {
            position: absolute;
            inset: 0;
            cursor: pointer;
            background-color: var(--rk-toggle-off);
            border-radius: 999px;
            transition: 0.2s ease;
        }

        .slider::before {
            content: "";
            position: absolute;
            height: 18px;
            width: 18px;
            left: 3px;
            top: 3px;
            background-color: #FFFFFF;
            border-radius: 50%;
            transition: 0.2s ease;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.15);
        }

        .switch input:checked+.slider {
            background-color: var(--rk-teal);
        }

        .switch input:checked+.slider::before {
            transform: translateX(18px);
        }

        /* Privacy Grid */
        .privacy-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 14px;
        }

        /* Devices Grid */
        .device-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 14px;
        }

        .device-card {
            border: 1px solid var(--rk-border-soft);
            border-radius: 10px;
            padding: 12px 14px;
            background: #FBFDFC;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .device-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .device-icon {
            width: 36px;
            height: 36px;
            border-radius: 9px;
            background: var(--rk-mint-soft);
            color: var(--rk-teal);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .device-meta strong {
            display: block;
            font-size: 12.5px;
            font-weight: 700;
            color: var(--rk-text-title);
        }

        .device-meta span {
            font-size: 11px;
            color: var(--rk-muted);
        }

        .badge-current {
            background: var(--rk-mint-soft);
            color: var(--rk-teal);
            border: 1px solid #C6E6D7;
            font-size: 11px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 999px;
            white-space: nowrap;
        }

        .btn-device-logout {
            border: 1px solid var(--rk-danger-border);
            background: #FFFFFF;
            color: var(--rk-danger);
            font-family: inherit;
            font-size: 11.5px;
            font-weight: 700;
            padding: 5px 12px;
            border-radius: 7px;
            cursor: pointer;
            transition: background 0.15s;
        }

        .btn-device-logout:hover {
            background: #FFF3F3;
        }

        /* Bottom Action Bar */
        .action-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 20px;
            padding-top: 16px;
            border-top: 1px solid var(--rk-border-soft);
        }

        .btn-group {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .btn {
            font-family: inherit;
            font-size: 12.5px;
            font-weight: 700;
            padding: 9px 18px;
            border-radius: 9px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.15s;
        }

        .btn-outline {
            background: #FFFFFF;
            border: 1px solid var(--rk-border);
            color: var(--rk-text-title);
        }

        .btn-outline:hover {
            background: #F4F9F7;
        }

        .btn-danger-outline {
            background: #FFFFFF;
            border: 1px solid var(--rk-danger-border);
            color: var(--rk-danger);
        }

        .btn-danger-outline:hover {
            background: #FFF3F3;
        }

        .btn-primary {
            background: var(--rk-teal);
            border: 1px solid var(--rk-teal);
            color: #FFFFFF;
            padding: 9px 22px;
        }

        .btn-primary:hover {
            background: var(--rk-teal-dark);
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

        /* Modal Konfirmasi Hapus Akun */
        .modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(8, 36, 54, 0.5);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 100;
            padding: 20px;
        }

        .modal-backdrop.open {
            display: flex;
        }

        .modal-card {
            background: #FFFFFF;
            border-radius: 16px;
            max-width: 420px;
            width: 100%;
            padding: 24px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.2);
        }

        .modal-card h3 {
            font-size: 17px;
            color: var(--rk-danger);
            margin-bottom: 8px;
        }

        .modal-card p {
            font-size: 13px;
            color: var(--rk-muted);
            line-height: 1.5;
            margin-bottom: 20px;
        }

        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .btn-danger-solid {
            background: var(--rk-danger);
            border: 1px solid var(--rk-danger);
            color: #FFFFFF;
        }

        .btn-danger-solid:hover {
            background: #B03939;
        }

        /* Responsif */
        @media (max-width: 1024px) {
            .page-wrapper {
                grid-template-columns: 1fr;
            }

            .sidebar {
                min-height: auto;
            }

            .two-col-grid,
            .privacy-grid,
            .device-grid,
            .summary-grid {
                grid-template-columns: 1fr;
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

            .main-card {
                padding: 18px;
            }

            .page-header {
                flex-direction: column;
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
            <div class="brand-logo" style="overflow: hidden;">
                <img src="{{ asset('images/logo.png') }}" alt="Logo ReKarya"
                    style="width: 100%; height: 100%; object-fit: contain; transform: scale(1.55); display: block;">
            </div>
            <div class="brand-text">Re<span>Karya</span></div>
        </a>

        <form action="{{ route('home') }}" method="GET" class="search-bar">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#6C818D" stroke-width="2"
                stroke-linecap="round">
                <circle cx="11" cy="11" r="7" />
                <path d="m20 20-3.5-3.5" />
            </svg>
            <input type="text" name="q" placeholder="Cari bahan olahan &amp; kreasi daur ulang...">
            <button type="submit" class="search-btn" aria-label="Cari">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="m9 6 6 6-6 6" />
                </svg>
            </button>
        </form>

        <div class="nav-actions">
            <a href="{{ route('cart.index') }}" class="nav-icon-btn" aria-label="Keranjang">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                    stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="9" cy="20" r="1.5" />
                    <circle cx="18" cy="20" r="1.5" />
                    <path d="M2 3h3l2.5 12.5a2 2 0 0 0 2 1.5h8.8a2 2 0 0 0 1.9-1.4L22 7H6" />
                </svg>
                <span class="nav-badge">2</span>
            </a>

            <a href="{{ route('notifications.index') }}" class="nav-icon-btn" aria-label="Notifikasi">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 8a6 6 0 1 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9" />
                    <path d="M13.73 21a2 2 0 0 1-3.46 0" />
                </svg>
                <span class="nav-badge">3</span>
            </a>

            <a href="{{ route('account.index') }}" class="nav-user-pill">
                <span class="nav-user-avatar">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                        <circle cx="12" cy="8" r="4" />
                        <path d="M4 20c0-4 3.6-6.5 8-6.5s8 2.5 8 6.5" />
                    </svg>
                </span>
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="m6 9 6 6 6-6" />
                </svg>
            </a>
        </div>
    </header>


    <!-- Konten Utama -->
    <div class="page-wrapper">

        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-profile">
                <div class="profile-avatar">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor">
                        <circle cx="12" cy="8" r="4" />
                        <path d="M4 20c0-4 3.6-6.5 8-6.5s8 2.5 8 6.5" />
                    </svg>
                </div>
                <div class="profile-meta">
                    <strong>{{ $user->name ?? 'ahmad_eco' }}</strong>
                    <a href="{{ url('/profil') }}">
                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path d="M12 20h9" />
                            <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z" />
                        </svg>
                        Ubah Profil
                    </a>
                </div>
            </div>

            <nav class="sidebar-menu">
                <a href="{{ url('/profil') }}" class="menu-group-title">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="8" r="4" />
                        <path d="M5 20a7 7 0 0 1 14 0" />
                    </svg>
                    Akun Saya
                </a>

                <div class="submenu">
                    <a href="{{ url('/profil') }}">Profil</a>
                    <a href="{{ url('/bank-kartu') }}">Bank &amp; Kartu</a>
                    <a href="{{ url('/alamat') }}">Alamat</a>
                    <a href="{{ url('/profile/password') }}">Ubah Password</a>
                    <a href="{{ route('pengaturan.index') }}" class="active">Pengaturan</a>
                    <a href="{{ url('/pengaturan-privasi') }}">Pengaturan Privasi</a>
                </div>

                <a href="{{ url('/pesanan') }}" class="menu-group-title">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z" />
                        <path d="M14 2v6h6" />
                        <path d="M8 13h8M8 17h5" />
                    </svg>
                    Pesanan Saya
                </a>

                <a href="{{ url('/notifikasi') }}" class="menu-group-title">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M18 8a6 6 0 1 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9" />
                        <path d="M13.73 21a2 2 0 0 1-3.46 0" />
                    </svg>
                    Notifikasi
                </a>

                <a href="{{ url('/toko') }}" class="menu-group-title">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 9l2-5h14l2 5" />
                        <path d="M5 9v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V9" />
                        <path d="M9 20v-6h6v6" />
                    </svg>
                    Toko Saya (Jual)
                </a>

                <a href="{{ url('/poin-eco') }}" class="menu-group-title">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="9" />
                        <path d="M12 7v10M8.5 11.5c1.5-2 5.5-2 7 0" />
                    </svg>
                    Poin Eco Saya
                </a>
            </nav>

            <div class="sidebar-logout">
                <form action="{{ url('/logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-sidebar-logout">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                            <path d="m16 17 5-5-5-5" />
                            <path d="M21 12H9" />
                        </svg>
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        <!-- Konten Pengaturan -->
        <main class="main-card">
            <div class="page-header">
                <div>
                    <h1>Pengaturan Akun</h1>
                    <p>Atur preferensi aplikasi, notifikasi, privasi, dan keamanan akun ReKarya Anda.</p>
                </div>
                <span class="updated-pill">Terakhir diperbarui: {{ $lastUpdated }}</span>
            </div>

            @if (session('success'))
                <div class="alert alert-success">
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <!-- Ringkasan Status -->
            <div class="summary-grid">
                <div class="summary-card">
                    <div class="summary-icon mint">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m5 12 5 5L20 7" />
                        </svg>
                    </div>
                    <div class="summary-meta">
                        <small>Status Akun</small>
                        <strong>Terverifikasi (Aktif)</strong>
                    </div>
                </div>

                <div class="summary-card">
                    <div class="summary-icon blue">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <rect x="3" y="5" width="18" height="14" rx="2" />
                            <path d="m3 7 9 6 9-6" />
                        </svg>
                    </div>
                    <div class="summary-meta">
                        <small>Email Utama</small>
                        <strong>{{ $maskedEmail }}</strong>
                    </div>
                </div>

                <div class="summary-card">
                    <div class="summary-icon amber">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path d="M12 3 4 6v6c0 5 3.5 8 8 9 4.5-1 8-4 8-9V6l-8-3Z" />
                        </svg>
                    </div>
                    <div class="summary-meta">
                        <small>Keamanan 2FA</small>
                        <strong
                            id="twoFaStatusLabel">{{ $setting->two_factor_enabled ? 'Aktif' : 'Belum Aktif' }}</strong>
                    </div>
                </div>
            </div>

            <!-- Form Utama Pengaturan -->
            <form id="settingsForm" action="{{ route('pengaturan.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="two-col-grid">
                    <!-- Preferensi Umum -->
                    <section class="section-box">
                        <h2 class="section-title">Preferensi Umum</h2>

                        <div class="form-group">
                            <label for="bahasa">Bahasa Aplikasi</label>
                            <select id="bahasa" name="bahasa" class="form-select">
                                <option value="id" {{ old('bahasa', $setting->bahasa) === 'id' ? 'selected' : '' }}>Bahasa
                                    Indonesia</option>
                                <option value="en" {{ old('bahasa', $setting->bahasa) === 'en' ? 'selected' : '' }}>
                                    English</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="zona_waktu">Zona Waktu</label>
                            <select id="zona_waktu" name="zona_waktu" class="form-select">
                                <option value="Asia/Jakarta" {{ old('zona_waktu', $setting->zona_waktu) === 'Asia/Jakarta' ? 'selected' : '' }}>WIB (UTC+7) — Jakarta</option>
                                <option value="Asia/Makassar" {{ old('zona_waktu', $setting->zona_waktu) === 'Asia/Makassar' ? 'selected' : '' }}>WITA (UTC+8) — Makassar
                                </option>
                                <option value="Asia/Jayapura" {{ old('zona_waktu', $setting->zona_waktu) === 'Asia/Jayapura' ? 'selected' : '' }}>WIT (UTC+9) — Jayapura
                                </option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="mata_uang">Mata Uang Tampilan</label>
                            <select id="mata_uang" name="mata_uang" class="form-select">
                                <option value="IDR" {{ old('mata_uang', $setting->mata_uang) === 'IDR' ? 'selected' : '' }}>Rupiah (IDR)</option>
                                <option value="USD" {{ old('mata_uang', $setting->mata_uang) === 'USD' ? 'selected' : '' }}>US Dollar (USD)</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="opsi_kemasan">Opsi Kemasan Default</label>
                            <select id="opsi_kemasan" name="opsi_kemasan" class="form-select">
                                <option value="wadah_sendiri" {{ old('opsi_kemasan', $setting->opsi_kemasan) === 'wadah_sendiri' ? 'selected' : '' }}>Ambil / Wadah Sendiri
                                    (Rp 0)</option>
                                <option value="kardus_daur_ulang" {{ old('opsi_kemasan', $setting->opsi_kemasan) === 'kardus_daur_ulang' ? 'selected' : '' }}>Kardus Daur Ulang
                                    (Rp 2.000)</option>
                                <option value="kertas_kraft" {{ old('opsi_kemasan', $setting->opsi_kemasan) === 'kertas_kraft' ? 'selected' : '' }}>Kertas Kraft Ramah
                                    Lingkungan (Rp 1.500)</option>
                            </select>
                        </div>
                    </section>

                    <!-- Notifikasi & Komunikasi -->
                    <section class="section-box">
                        <h2 class="section-title">Notifikasi &amp; Komunikasi</h2>

                        <div class="toggle-list">
                            <div class="toggle-item">
                                <div class="toggle-info">
                                    <strong>Status Pesanan</strong>
                                    <span>Info saat pesanan diproses, dikirim, atau selesai.</span>
                                </div>
                                <label class="switch">
                                    <input type="checkbox" name="notif_status_pesanan" value="1" {{ old('notif_status_pesanan', $setting->notif_status_pesanan) ? 'checked' : '' }}>
                                    <span class="slider"></span>
                                </label>
                            </div>

                            <div class="toggle-item">
                                <div class="toggle-info">
                                    <strong>Promo &amp; Poin Eco</strong>
                                    <span>Diskon bahan olahan dan penukaran Poin Eco.</span>
                                </div>
                                <label class="switch">
                                    <input type="checkbox" name="notif_promo_eco" value="1" {{ old('notif_promo_eco', $setting->notif_promo_eco) ? 'checked' : '' }}>
                                    <span class="slider"></span>
                                </label>
                            </div>

                            <div class="toggle-item">
                                <div class="toggle-info">
                                    <strong>Pesan Pembeli / Penjual</strong>
                                    <span>Pemberitahuan instan untuk chat transaksi baru.</span>
                                </div>
                                <label class="switch">
                                    <input type="checkbox" name="notif_pesan" value="1" {{ old('notif_pesan', $setting->notif_pesan) ? 'checked' : '' }}>
                                    <span class="slider"></span>
                                </label>
                            </div>

                            <div class="toggle-item">
                                <div class="toggle-info">
                                    <strong>Newsletter Email</strong>
                                    <span>Ringkasan mingguan produk kreasi terbaru.</span>
                                </div>
                                <label class="switch">
                                    <input type="checkbox" name="notif_newsletter" value="1" {{ old('notif_newsletter', $setting->notif_newsletter) ? 'checked' : '' }}>
                                    <span class="slider"></span>
                                </label>
                            </div>
                        </div>
                    </section>
                </div>

                <!-- Privasi & Keamanan -->
                <section class="section-box">
                    <h2 class="section-title">Privasi &amp; Keamanan</h2>
                    <div class="privacy-grid">
                        <div class="toggle-item">
                            <div class="toggle-info">
                                <strong>Tampilkan Toko di Pencarian</strong>
                                <span>Izinkan pembeli menemukan
                                    Toko_{{ str_replace(' ', '', ucwords($user->name ?? 'AhmadEco')) }} di
                                    katalog.</span>
                            </div>
                            <label class="switch">
                                <input type="checkbox" name="tampilkan_toko" value="1" {{ old('tampilkan_toko', $setting->tampilkan_toko) ? 'checked' : '' }}>
                                <span class="slider"></span>
                            </label>
                        </div>

                        <div class="toggle-item">
                            <div class="toggle-info">
                                <strong>Autentikasi Dua Langkah (2FA)</strong>
                                <span>Verifikasi kode OTP saat login dari perangkat baru.</span>
                            </div>
                            <label class="switch">
                                <input id="twoFaToggle" type="checkbox" name="two_factor_enabled" value="1" {{ old('two_factor_enabled', $setting->two_factor_enabled) ? 'checked' : '' }}>
                                <span class="slider"></span>
                            </label>
                        </div>
                    </div>
                </section>
            </form>

            <!-- Perangkat yang Sedang Login (di luar form utama agar tidak nested) -->
            <section class="section-box">
                <h2 class="section-title">Perangkat yang Sedang Login</h2>
                <div class="device-grid">
                    @foreach ($devices as $device)
                        <div class="device-card">
                            <div class="device-left">
                                <div class="device-icon">
                                    @if ($device['type'] === 'mobile')
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2">
                                            <rect x="7" y="2" width="10" height="20" rx="2" />
                                            <circle cx="12" cy="18" r="0.8" fill="currentColor" />
                                        </svg>
                                    @else
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2">
                                            <rect x="2" y="4" width="20" height="13" rx="2" />
                                            <path d="M8 21h8M12 17v4" />
                                        </svg>
                                    @endif
                                </div>
                                <div class="device-meta">
                                    <strong>{{ $device['name'] }}</strong>
                                    <span>{{ $device['location'] }} · {{ $device['status'] }}</span>
                                </div>
                            </div>

                            @if ($device['is_current'])
                                <span class="badge-current">Perangkat Ini</span>
                            @else
                                <form action="{{ route('pengaturan.device.logout', $device['id']) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-device-logout">Keluar</button>
                                </form>
                            @endif
                        </div>
                    @endforeach
                </div>
            </section>

            <!-- Bar Aksi Bawah -->
            <div class="action-bar">
                <div class="btn-group">
                    <a href="{{ url('/profile/password') }}" class="btn btn-outline">Ubah Password</a>
                    <a href="{{ route('pengaturan.download') }}" class="btn btn-outline">Unduh Data Akun</a>
                    <button type="button" class="btn btn-danger-outline" id="openDeleteModal">Hapus Akun</button>
                </div>
                <div class="btn-group">
                    <button type="reset" form="settingsForm" class="btn btn-outline">Reset</button>
                    <button type="submit" form="settingsForm" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </div>
        </main>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div>&copy; 2026 ReKarya &mdash; Universitas YARSI</div>
        <div class="footer-links">
            <a href="{{ url('/') }}">Beranda</a>
            <a href="{{ url('/katalog') }}">Katalog Produk</a>
        </div>
    </footer>

    <!-- Modal Konfirmasi Hapus Akun -->
    <div class="modal-backdrop" id="deleteAccountModal" role="dialog" aria-modal="true"
        aria-labelledby="deleteModalTitle">
        <div class="modal-card">
            <h3 id="deleteModalTitle">Hapus Akun Permanen?</h3>
            <p>Tindakan ini akan menghapus akun ReKarya Anda beserta seluruh preferensi dan riwayat terkait secara
                permanen. Tindakan ini tidak dapat dibatalkan.</p>
            <div class="modal-actions">
                <button type="button" class="btn btn-outline" id="closeDeleteModal">Batal</button>
                <form action="{{ route('pengaturan.account.destroy') }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger-solid">Ya, Hapus Akun</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        const twoFaToggle = document.getElementById('twoFaToggle');
        const twoFaLabel = document.getElementById('twoFaStatusLabel');
        const settingsForm = document.getElementById('settingsForm');

        const syncTwoFaLabel = () => {
            if (!twoFaToggle || !twoFaLabel) return;
            twoFaLabel.textContent = twoFaToggle.checked ? 'Aktif' : 'Belum Aktif';
        };

        twoFaToggle?.addEventListener('change', syncTwoFaLabel);
        settingsForm?.addEventListener('reset', () => setTimeout(syncTwoFaLabel, 10));

        const deleteModal = document.getElementById('deleteAccountModal');
        document.getElementById('openDeleteModal')?.addEventListener('click', () => {
            deleteModal.classList.add('open');
        });
        document.getElementById('closeDeleteModal')?.addEventListener('click', () => {
            deleteModal.classList.remove('open');
        });
        deleteModal?.addEventListener('click', (e) => {
            if (e.target === deleteModal) {
                deleteModal.classList.remove('open');
            }
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                deleteModal?.classList.remove('open');
            }
        });
    </script>
</body>

</html>