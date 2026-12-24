@extends('layouts.app')

@section('title', 'Masuk — ReKarya')

@section('content')
<main class="rk-auth-page">
    <section class="auth-card">

        <!-- Panel Kiri: Identitas & Keunggulan -->
        <div class="auth-left">
            <div class="auth-left-content">
                <span class="auth-badge">Marketplace Daur Ulang</span>

                <h1>Ubah Limbah Menjadi<br>Karya Berharga</h1>

                <p class="auth-desc">
                    Masuk ke akun ReKarya untuk berbelanja bahan olahan, menjual kreasi daur ulang, dan memantau pesananmu dalam satu tempat.
                </p>

                <ul class="auth-benefits">
                    <li>
                        <span class="check-circle" aria-hidden="true">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#0D4271" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12" />
                            </svg>
                        </span>
                        Bahan olahan &amp; kreasi jadi terverifikasi
                    </li>
                    <li>
                        <span class="check-circle" aria-hidden="true">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#0D4271" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12" />
                            </svg>
                        </span>
                        Transaksi aman dengan berbagai metode bayar
                    </li>
                    <li>
                        <span class="check-circle" aria-hidden="true">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#0D4271" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12" />
                            </svg>
                        </span>
                        Kelola produk &amp; pantau pesanan dengan mudah
                    </li>
                </ul>
            </div>

            <!-- Ornamen daun transparan kanan bawah -->
            <div class="auth-watermark" aria-hidden="true">
                <svg viewBox="0 0 160 160" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="88" cy="88" r="72" fill="#67BC8C" fill-opacity="0.16" />
                    <path d="M56 118 C48 84 72 52 118 44 C114 90 88 118 56 118 Z" fill="#67BC8C" fill-opacity="0.34" />
                    <path d="M56 118 L112 50" stroke="#0D4271" stroke-opacity="0.28" stroke-width="3" stroke-linecap="round" />
                </svg>
            </div>
        </div>

        <!-- Panel Kanan: Form Login -->
        <div class="auth-right">
            <h2>Masuk ke ReKarya</h2>
            <p class="auth-subtitle">Silakan masukkan email/username dan kata sandi akun Anda.</p>

            @if (session('status'))
            <div class="auth-alert auth-alert-success">
                {{ session('status') }}
            </div>
            @endif

            @if ($errors->any())
            <div class="auth-alert auth-alert-error">
                {{ $errors->first() }}
            </div>
            @endif

            <form action="{{ route('login.process') }}" method="POST" class="auth-form">
                @csrf

                <!-- Email atau Username -->
                <div class="form-group">
                    <label for="login">Email atau Username</label>
                    <div class="input-icon-wrap">
                        <span class="input-icon" aria-hidden="true">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                                <circle cx="12" cy="7" r="4" />
                            </svg>
                        </span>
                        <input
                            type="text"
                            id="login"
                            name="login"
                            value="{{ old('login') }}"
                            placeholder="contoh: ahmad_eco atau ahmad@email.com"
                            autocomplete="username"
                            required
                            autofocus>
                    </div>
                </div>

                <!-- Kata Sandi -->
                <div class="form-group">
                    <label for="password">Kata Sandi</label>
                    <div class="input-icon-wrap">
                        <span class="input-icon" aria-hidden="true">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2" />
                                <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                            </svg>
                        </span>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Masukkan kata sandi"
                            autocomplete="current-password"
                            class="has-toggle"
                            required>
                        <button
                            type="button"
                            class="btn-toggle-pass"
                            id="togglePasswordBtn"
                            aria-label="Tampilkan kata sandi">
                            <svg id="eyeOpenIcon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                            <svg id="eyeClosedIcon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display: none;">
                                <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94" />
                                <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19" />
                                <line x1="1" y1="1" x2="23" y2="23" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Ingat Saya & Lupa Kata Sandi -->
                <div class="auth-options">
                    <label class="remember-label">
                        <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                        <span>Ingat saya</span>
                    </label>
                    <a href="{{ \Illuminate\Support\Facades\Route::has('password.request') ? route('password.request') : '#' }}" class="forgot-link">
                        Lupa kata sandi?
                    </a>
                </div>

                <button type="submit" class="btn-auth-submit">Masuk</button>
            </form>

            <div class="auth-divider">
                <span>atau</span>
            </div>

            <p class="auth-switch">
                Belum punya akun ReKarya?
                <a href="{{ \Illuminate\Support\Facades\Route::has('register') ? route('register') : '#' }}">Daftar sekarang</a>
            </p>
        </div>

    </section>
</main>

<script>
    (function() {
        const toggleBtn = document.getElementById('togglePasswordBtn');
        const passInput = document.getElementById('password');
        const eyeOpen = document.getElementById('eyeOpenIcon');
        const eyeClosed = document.getElementById('eyeClosedIcon');

        if (toggleBtn && passInput) {
            toggleBtn.addEventListener('click', function() {
                const isHidden = passInput.type === 'password';
                passInput.type = isHidden ? 'text' : 'password';
                eyeOpen.style.display = isHidden ? 'none' : 'block';
                eyeClosed.style.display = isHidden ? 'block' : 'none';
                toggleBtn.setAttribute('aria-label', isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
            });
        }
    })();
</script>
@endsection