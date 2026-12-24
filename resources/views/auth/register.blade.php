@extends('layouts.app')

@section('title', 'Daftar Akun — ReKarya')

@section('content')
<main class="rk-auth-page">
    <section class="auth-card auth-card-register">

        <!-- Panel Kiri: Ajakan Bergabung -->
        <div class="auth-left">
            <div class="auth-left-content">
                <span class="auth-badge">Gabung ReKarya</span>

                <h1>Mulai Berkontribusi<br>untuk Bumi</h1>

                <p class="auth-desc">
                    Buat akun gratis untuk mulai berbelanja bahan olahan ramah lingkungan atau membuka toko kreasi daur ulang milikmu sendiri.
                </p>

                <ul class="auth-benefits">
                    <li>
                        <span class="check-circle" aria-hidden="true">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#0D4271" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12" />
                            </svg>
                        </span>
                        Pendaftaran cepat, gratis, dan tanpa ribet
                    </li>
                    <li>
                        <span class="check-circle" aria-hidden="true">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#0D4271" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12" />
                            </svg>
                        </span>
                        Bisa langsung membeli &amp; menjual produk
                    </li>
                    <li>
                        <span class="check-circle" aria-hidden="true">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#0D4271" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12" />
                            </svg>
                        </span>
                        Pantau pesanan &amp; riwayat transaksi lebih mudah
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

        <!-- Panel Kanan: Form Register -->
        <div class="auth-right auth-right-register">
            <h2>Buat Akun Baru</h2>
            <p class="auth-subtitle">Lengkapi data di bawah ini untuk mendaftar di ReKarya.</p>

            @if ($errors->any())
            <div class="auth-alert auth-alert-error">
                {{ $errors->first() }}
            </div>
            @endif

            <form action="{{ route('register.process') }}" method="POST" class="auth-form">
                @csrf

                <!-- Baris 1: Nama Lengkap & Username -->
                <div class="form-row-2">
                    <div class="form-group">
                        <label for="name">Nama Lengkap</label>
                        <div class="input-icon-wrap">
                            <span class="input-icon" aria-hidden="true">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                                    <circle cx="12" cy="7" r="4" />
                                </svg>
                            </span>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name') }}"
                                placeholder="Ahmad Pratama"
                                autocomplete="name"
                                class="@error('name') is-invalid @enderror"
                                required
                                autofocus>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="username">Username</label>
                        <div class="input-icon-wrap">
                            <span class="input-icon" aria-hidden="true">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="4" />
                                    <path d="M16 8v5a3 3 0 0 0 6 0v-1a10 10 0 1 0-3.92 7.94" />
                                </svg>
                            </span>
                            <input
                                type="text"
                                id="username"
                                name="username"
                                value="{{ old('username') }}"
                                placeholder="ahmad_eco"
                                autocomplete="username"
                                class="@error('username') is-invalid @enderror"
                                required>
                        </div>
                    </div>
                </div>

                <!-- Baris 2: Email (Full Width) -->
                <div class="form-group">
                    <label for="email">Email</label>
                    <div class="input-icon-wrap">
                        <span class="input-icon" aria-hidden="true">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="4" width="20" height="16" rx="2" />
                                <polyline points="22,6 12,13 2,6" />
                            </svg>
                        </span>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="contoh: ahmad@email.com"
                            autocomplete="email"
                            class="@error('email') is-invalid @enderror"
                            required>
                    </div>
                </div>

                <!-- Baris 3: Kata Sandi & Konfirmasi Sandi -->
                <div class="form-row-2">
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
                                placeholder="Min. 8 karakter"
                                autocomplete="new-password"
                                class="has-toggle @error('password') is-invalid @enderror"
                                required>
                            <button
                                type="button"
                                class="btn-toggle-pass"
                                data-target="password"
                                aria-label="Tampilkan kata sandi">
                                <svg class="eye-open" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                                <svg class="eye-closed" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display: none;">
                                    <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94" />
                                    <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19" />
                                    <line x1="1" y1="1" x2="23" y2="23" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation">Konfirmasi Sandi</label>
                        <div class="input-icon-wrap">
                            <span class="input-icon" aria-hidden="true">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                                </svg>
                            </span>
                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                placeholder="Ulangi kata sandi"
                                autocomplete="new-password"
                                class="has-toggle @error('password') is-invalid @enderror"
                                required>
                            <button
                                type="button"
                                class="btn-toggle-pass"
                                data-target="password_confirmation"
                                aria-label="Tampilkan konfirmasi kata sandi">
                                <svg class="eye-open" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                                <svg class="eye-closed" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display: none;">
                                    <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94" />
                                    <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19" />
                                    <line x1="1" y1="1" x2="23" y2="23" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Persetujuan Syarat & Ketentuan -->
                <div class="terms-wrap">
                    <label class="terms-label">
                        <input type="checkbox" name="terms" value="1" {{ old('terms') ? 'checked' : '' }} required>
                        <span>
                            Saya menyetujui
                            <a href="#">Syarat &amp; Ketentuan</a>
                            serta
                            <a href="#">Kebijakan Privasi</a>
                        </span>
                    </label>
                </div>

                <button type="submit" class="btn-auth-submit">Daftar Sekarang</button>
            </form>

            <div class="auth-divider">
                <span>atau</span>
            </div>

            <p class="auth-switch">
                Sudah punya akun ReKarya?
                <a href="{{ route('login') }}">Masuk sekarang</a>
            </p>
        </div>

    </section>
</main>

<script>
    (function() {
        document.querySelectorAll('.btn-toggle-pass[data-target]').forEach(function(btn) {
            btn.addEventListener('click', function() {
                const input = document.getElementById(btn.getAttribute('data-target'));
                if (!input) return;

                const isHidden = input.type === 'password';
                input.type = isHidden ? 'text' : 'password';

                const eyeOpen = btn.querySelector('.eye-open');
                const eyeClosed = btn.querySelector('.eye-closed');
                if (eyeOpen && eyeClosed) {
                    eyeOpen.style.display = isHidden ? 'none' : 'block';
                    eyeClosed.style.display = isHidden ? 'block' : 'none';
                }

                btn.setAttribute('aria-label', isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
            });
        });
    })();
</script>
@endsection