<header class="rk-navbar">
    <a href="{{ route('home') }}" class="rk-brand">
        <div class="rk-logo-tile">
            @php
            $logoFile = 'images/logo.png';
            @endphp

            <img src="{{ asset($logoFile) }}" alt="Logo ReKarya" class="rk-logo-img">

        </div>
        <span class="rk-brand-name">Re<span>Karya</span></span>
    </a>

    @if (request()->routeIs('login', 'register', 'password.*'))
    <a href="{{ route('home') }}" class="btn-back-nav">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <line x1="19" y1="12" x2="5" y2="12" />
            <polyline points="12 19 5 12 12 5" />
        </svg>
        Kembali ke Beranda
    </a>
    @else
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
    @endif
</header>