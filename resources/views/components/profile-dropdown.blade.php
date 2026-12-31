@auth
<div class="rk-profile-dd" id="rkProfileDropdown">
    <button type="button" class="rk-dd-trigger" id="rkProfileTrigger" aria-expanded="false" aria-haspopup="true">
        <span class="rk-dd-avatar">
    @php
        $navUser = Auth::user();
    @endphp
    @if ($navUser && !empty($navUser->profile_picture) && file_exists(public_path($navUser->profile_picture)))
        <img
            src="{{ asset($navUser->profile_picture) }}"
            alt="{{ $navUser->username ?? $navUser->name ?? 'Akun' }}"
            class="rk-dd-avatar-img"
        >
    @else
        <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor">
            <circle cx="12" cy="8" r="4"/>
            <path d="M4 20c0-4 3.6-6.5 8-6.5s8 2.5 8 6.5"/>
        </svg>
    @endif
</span>
        <span class="rk-dd-label">{{ Auth::user()->name ?? 'Akun' }}</span>
        <svg class="rk-dd-chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
            <path d="m6 9 6 6 6-6"/>
        </svg>
    </button>

    <div class="rk-dd-menu" id="rkProfileMenu" role="menu">
        <div class="rk-dd-header">
            <div class="rk-dd-header-name">{{ Auth::user()->name ?? 'Pengguna ReKarya' }}</div>
            <div class="rk-dd-header-email">{{ Auth::user()->email ?? '' }}</div>
        </div>

        <div class="rk-dd-section-label">Settings</div>

        <a href="{{ route('account.index') }}" class="rk-dd-item" role="menuitem">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="8" r="4"/>
                <path d="M4 20c0-4 3.6-6.5 8-6.5s8 2.5 8 6.5"/>
            </svg>
            <span>Profil</span>
        </a>

        <a href="{{ route('orders.index') }}" class="rk-dd-item" role="menuitem">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/>
                <path d="M14 2v6h6"/>
                <path d="M8 13h8"/>
                <path d="M8 17h5"/>
            </svg>
            <span>Riwayat Pesanan Saya</span>
        </a>

        <a href="{{ route('seller.products') }}" class="rk-dd-item" role="menuitem">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 9l1.5-5h15L21 9"/>
                <path d="M4 9v10a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1V9"/>
                <path d="M9 20v-6h6v6"/>
            </svg>
            <span>Store</span>
        </a>

        <a href="{{ route('language.index') }}" class="rk-dd-item" role="menuitem">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="9"/>
                <path d="M3 12h18"/>
                <path d="M12 3a14 14 0 0 1 0 18"/>
                <path d="M12 3a14 14 0 0 0 0 18"/>
            </svg>
            <span>Bahasa</span>
            <span class="rk-dd-pill">ID</span>
        </a>

        <a href="{{ route('eco-point.index') }}" class="rk-dd-item" role="menuitem">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M19 5c-7 0-12 3.5-13 11 0 1 .9 2 2 2 7.5-1 11-6 11-13Z"/>
                <path d="M6 18c3-3.5 6-6 10-9"/>
            </svg>
            <span>Eco Point</span>
        </a>

        <a href="{{ route('support.index') }}" class="rk-dd-item" role="menuitem">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 12a9 9 0 1 1 18 0"/>
                <path d="M21 12v4a2 2 0 0 1-2 2h-1a1 1 0 0 1-1-1v-4a1 1 0 0 1 1-1h3Z"/>
                <path d="M3 12v4a2 2 0 0 0 2 2h1a1 1 0 0 0 1-1v-4a1 1 0 0 0-1-1H3Z"/>
            </svg>
            <span>Customer Support</span>
        </a>

        <div class="rk-dd-divider"></div>

        <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
            @csrf
            <button type="submit" class="rk-dd-item rk-dd-logout" role="menuitem">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                    <path d="m16 17 5-5-5-5"/>
                    <path d="M21 12H9"/>
                </svg>
                <span>Keluar</span>
            </button>
        </form>
    </div>
</div>

<style>
    .rk-profile-dd {
        position: relative;
        display: inline-block;
    }

    .rk-dd-trigger {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 4px 12px 4px 4px;
        border-radius: 999px;
        border: 1px solid rgba(114, 214, 173, 0.6);
        background: rgba(255, 255, 255, 0.1);
        color: #FFFFFF;
        font-family: inherit;
        font-size: 12.5px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.15s, border-color 0.15s;
    }

    .rk-dd-trigger:hover {
        background: rgba(255, 255, 255, 0.18);
        border-color: rgba(114, 214, 173, 0.9);
    }

    .rk-dd-avatar {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background: #D8F0E5;
        color: #0D4271;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        overflow: hidden; /* <-- tambahkan baris ini */
    }

    /* <-- tambahkan blok ini */
    .rk-dd-avatar-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .rk-dd-label {
        max-width: 110px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .rk-dd-chevron {
        transition: transform 0.2s ease;
    }

    .rk-profile-dd.open .rk-dd-chevron {
        transform: rotate(180deg);
    }

    .rk-dd-menu {
        position: absolute;
        top: calc(100% + 10px);
        right: 0;
        width: 245px;
        background: #FFFFFF;
        border: 1px solid #D4E6DD;
        border-radius: 14px;
        box-shadow: 0 14px 32px rgba(11, 69, 103, 0.16);
        padding: 8px;
        opacity: 0;
        visibility: hidden;
        transform: translateY(-6px);
        transition: opacity 0.16s ease, transform 0.16s ease, visibility 0.16s;
        z-index: 200;
    }

    .rk-profile-dd.open .rk-dd-menu {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }

    .rk-dd-header {
        padding: 8px 10px 10px;
        border-bottom: 1px solid #E5EFEA;
        margin-bottom: 6px;
    }

    .rk-dd-header-name {
        font-size: 13px;
        font-weight: 800;
        color: #0D4565;
    }

    .rk-dd-header-email {
        font-size: 11.5px;
        color: #6C818D;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .rk-dd-section-label {
        font-size: 10.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        color: #7D94A0;
        padding: 4px 10px 4px;
    }

    .rk-dd-item {
        width: 100%;
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 9px 10px;
        border-radius: 9px;
        border: none;
        background: transparent;
        font-family: inherit;
        font-size: 13px;
        font-weight: 600;
        color: #1B3B4B;
        text-decoration: none;
        cursor: pointer;
        transition: background 0.12s, color 0.12s;
    }

    .rk-dd-item svg {
        color: #16656E;
        flex-shrink: 0;
    }

    .rk-dd-item:hover {
        background: #E5F4EE;
        color: #0D4565;
    }

    .rk-dd-pill {
        margin-left: auto;
        font-size: 10.5px;
        font-weight: 800;
        color: #16656E;
        background: #E5F4EE;
        border: 1px solid #C8E6D8;
        padding: 1px 7px;
        border-radius: 999px;
    }

    .rk-dd-divider {
        height: 1px;
        background: #E5EFEA;
        margin: 6px 0;
    }

    .rk-dd-logout {
        color: #B83D3D;
    }

    .rk-dd-logout svg {
        color: #B83D3D;
    }

    .rk-dd-logout:hover {
        background: #FDECEC;
        color: #962E2E;
    }
</style>

<script>
    (function () {
        const dd = document.getElementById('rkProfileDropdown');
        const trigger = document.getElementById('rkProfileTrigger');
        if (!dd || !trigger) return;

        trigger.addEventListener('click', function (e) {
            e.stopPropagation();
            const isOpen = dd.classList.toggle('open');
            trigger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });

        document.addEventListener('click', function (e) {
            if (!dd.contains(e.target)) {
                dd.classList.remove('open');
                trigger.setAttribute('aria-expanded', 'false');
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                dd.classList.remove('open');
                trigger.setAttribute('aria-expanded', 'false');
            }
        });
    })();
</script>
@else
    <a href="{{ route('login') }}" class="nav-user-pill" style="padding: 7px 14px;">Masuk</a>
@endauth