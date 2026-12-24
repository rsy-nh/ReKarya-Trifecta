<header class="rk-navbar">
    <a href="{{ route('home') }}" class="rk-brand">
        <div class="rk-logo-tile">
            {{-- ======================================================
                 TEMPAT MENGGANTI LOGO:
                 1. Buat folder: public/images/
                 2. Simpan file logo kamu di sana (misal: logo-rekarya.png)
                 3. Ubah nama file pada $logoFile jika berbeda.
                 Selama file gambar belum ada, logo SVG daun tetap tampil.
                 ====================================================== --}}
            @php
            $logoFile = 'images/logo.png';
            @endphp

            @if (file_exists(public_path($logoFile)))
            <img src="{{ asset($logoFile) }}" alt="Logo ReKarya" class="rk-logo-img">
            @else
            {{-- Jika ingin mengganti kode SVG manual, ganti tag <svg> di bawah ini --}}
            <svg class="rk-logo-img" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path d="M19.2 39.0 C14.0 29.0 20.5 20.5 32.2 18.0 C38.5 16.6 43.0 14.0 46.5 10.2 C42.5 15.0 36.5 19.2 29.8 24.5 C24.5 28.8 21.0 33.8 19.2 39.0 Z" fill="#67BC8C" />
                <path d="M46.5 10.2 C51.0 22.0 47.0 36.5 36.5 41.8 C31.2 44.5 25.5 44.0 22.2 44.0 C21.2 47.2 21.2 50.8 21.2 53.6 C19.6 54.6 18.2 54.6 18.2 53.6 C18.2 49.0 19.2 43.8 22.2 38.8 C26.8 31.2 33.8 24.2 40.8 19.2 C42.8 17.6 44.8 15.0 46.5 10.2 Z" fill="#226D7F" />
                <path d="M25.2 37.5 C30.2 31.0 36.8 24.5 43.2 18.8 C44.0 27.5 39.2 35.8 32.5 38.6 C29.2 39.8 26.8 39.0 25.2 37.5 Z" fill="#67BC8C" />
            </svg>
            @endif
        </div>
        <span class="rk-brand-name">Re<span>Karya</span></span>
    </a>

    @guest
    <a href="{{ route('login') }}" class="btn-login-nav">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#0D4271" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4" />
            <polyline points="10 17 15 12 10 7" />
            <line x1="15" y1="12" x2="3" y2="12" />
        </svg>
        Login
    </a>
    @endguest


    {{-- Tahap berikutnya: @auth akan menampilkan Search Bar, Keranjang, Notifikasi, & Dropdown Profil --}}
</header>