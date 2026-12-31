<header class="rk-header">
    <div class="rk-container rk-nav">
        <a href="{{ route('home') }}" class="rk-brand">
            <img src="{{ asset('images/logo.png') }}" alt="ReKarya" class="rk-logo">
            <span>ReKarya</span>
        </a>

        @auth
        @php
        $cartCount = \Illuminate\Support\Facades\DB::table('carts')->where('user_id', auth()->id())->sum('quantity');
        $notifCount = \Illuminate\Support\Facades\DB::table('notifications')->where('user_id', auth()->id())->where('is_read', false)->count();
        @endphp

        <form action="{{ route('home') }}" method="GET" class="rk-search">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari kreasi daur ulang atau bahan olahan...">
            <button type="submit" class="rk-btn rk-btn-sm">Cari</button>
        </form>

        <div class="rk-nav-actions">
            <a href="{{ route('cart.index') }}" class="rk-icon-btn" title="Keranjang">
                🛒@if ($cartCount > 0)<span class="rk-badge">{{ $cartCount }}</span>@endif
            </a>
            <a href="{{ route('notifications.index') }}" class="rk-icon-btn" title="Notifikasi">
                🔔@if ($notifCount > 0)<span class="rk-badge">{{ $notifCount }}</span>@endif
            </a>

            <div class="rk-dd" id="profileDd">
                <button type="button" class="rk-dd-btn" onclick="document.getElementById('profileDd').classList.toggle('open')">
                    @if (auth()->user()->avatar_url)
                    <img src="{{ auth()->user()->avatar_url }}" alt="Avatar" class="rk-avatar">
                    @else
                    <span class="rk-avatar">{{ strtoupper(substr(auth()->user()->display_name, 0, 1)) }}</span>
                    @endif
                    <span>{{ auth()->user()->display_name }}</span>
                </button>
                <div class="rk-dd-menu">
                    <div class="rk-dd-head">
                        <strong>{{ auth()->user()->display_name }}</strong><br>
                        🌱 {{ number_format(auth()->user()->eco_points) }} Poin Eco
                    </div>
                    <a href="{{ route('account.index') }}" class="rk-dd-item">Akun & Pengaturan</a>
                    <a href="{{ route('store.index') }}" class="rk-dd-item">Toko Saya</a>
                    <a href="{{ route('orders.index') }}" class="rk-dd-item">Pesanan Saya</a>
                    <a href="{{ route('language.index') }}" class="rk-dd-item">
                        <span>Bahasa</span>
                        <span class="rk-pill">{{ strtoupper(app()->getLocale()) }}</span>
                    </a>
                    @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="rk-dd-item">
                        <span>Panel Admin</span>
                        <span class="rk-pill admin">ADMIN</span>
                    </a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST" style="margin-top:4px;border-top:1px solid var(--rk-border);padding-top:4px;">
                        @csrf
                        <button type="submit" class="rk-dd-item" style="color:var(--rk-danger);font-weight:700;">Keluar</button>
                    </form>
                </div>
            </div>
        </div>
        @else
        <div class="rk-nav-actions">
            <a href="{{ route('login') }}" class="rk-btn">Login</a>
        </div>
        @endauth
    </div>
</header>