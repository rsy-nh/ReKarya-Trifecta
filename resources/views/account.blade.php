@extends('layouts.app')
@section('title', 'Akun & Pengaturan - ReKarya')

@section('content')
<div class="rk-tabs">
    <a href="{{ route('account.index') }}" class="rk-chip {{ $tab === 'profil' ? 'active' : '' }}">Profil &amp; Password</a>
    <a href="{{ route('language.index') }}" class="rk-chip {{ $tab === 'bahasa' ? 'active' : '' }}">Bahasa</a>
    <a href="{{ route('notifications.index') }}" class="rk-chip {{ $tab === 'notifikasi' ? 'active' : '' }}">Notifikasi</a>
</div>

@if ($tab === 'profil')
<div class="rk-row">
    <div class="rk-card rk-col">
        <h3 style="margin-top:0;">Edit Profil (🌱 {{ number_format($user->eco_points) }} Poin Eco)</h3>
        <div style="display:flex;align-items:center;gap:14px;margin-bottom:14px;">
            @if ($user->avatar_url)
            <img src="{{ $user->avatar_url }}" style="width:68px;height:68px;border-radius:50%;object-fit:cover;">
            @else
            <div class="rk-avatar" style="width:68px;height:68px;font-size:26px;">{{ strtoupper(substr($user->display_name, 0, 1)) }}</div>
            @endif
            @if ($user->profile_picture)
            <form action="{{ route('account.picture.delete') }}" method="POST">
                @csrf @method('DELETE')
                <button type="submit" class="rk-btn rk-btn-danger rk-btn-sm">Hapus Foto</button>
            </form>
            @endif
        </div>
        <form action="{{ route('account.update') }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="rk-field">
                <label>Foto Profil (JPG/PNG/WebP, maks. 2MB)</label>
                <input type="file" name="profile_picture" accept="image/*" class="rk-input" onchange="if(this.files[0]?.size>2097152){alert('Maksimal 2 MB.');this.value='';}">
            </div>
            <div class="rk-field"><label>Nama Lengkap</label><input type="text" name="name" value="{{ old('name', $user->name) }}" class="rk-input" maxlength="100" required></div>
            <div class="rk-field"><label>Username</label><input type="text" name="username" value="{{ old('username', $user->username) }}" class="rk-input" maxlength="50" required></div>
            <div class="rk-field"><label>Email</label><input type="email" name="email" value="{{ old('email', $user->email) }}" class="rk-input" maxlength="100" required></div>
            <button type="submit" class="rk-btn">Simpan Profil</button>
        </form>
    </div>

    <div class="rk-col" style="display:flex;flex-direction:column;gap:18px;">
        <div class="rk-card">
            <h3 style="margin-top:0;">Ubah Kata Sandi</h3>
            <form action="{{ route('account.password') }}" method="POST">
                @csrf @method('PUT')
                @foreach (['current_password' => 'Password Saat Ini', 'password' => 'Password Baru', 'password_confirmation' => 'Konfirmasi Password Baru'] as $field => $lbl)
                <div class="rk-field">
                    <label>{{ $lbl }}</label>
                    <div class="rk-pw-wrap">
                        <input type="password" name="{{ $field }}" class="rk-input" @if($field !=='current_password' ) minlength="8" @endif required>
                        <button type="button" class="rk-eye" onclick="togglePassword(this)">👁</button>
                    </div>
                </div>
                @endforeach
                <button type="submit" class="rk-btn">Ubah Password</button>
            </form>
        </div>

        <div class="rk-card">
            <h3 style="margin-top:0;">Preferensi &amp; Notifikasi</h3>
            <form action="{{ route('account.settings') }}" method="POST">
                @csrf @method('PUT')
                <div class="rk-row" style="gap:10px;">
                    <div class="rk-field" style="flex:1;">
                        <label>Zona Waktu</label>
                        <select name="zona_waktu" class="rk-input">
                            @foreach (['Asia/Jakarta', 'Asia/Makassar', 'Asia/Jayapura'] as $tz)
                            <option value="{{ $tz }}" {{ $user->setting('zona_waktu') === $tz ? 'selected' : '' }}>{{ $tz }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="rk-field" style="flex:1;">
                        <label>Mata Uang</label>
                        <select name="mata_uang" class="rk-input">
                            <option value="IDR" {{ $user->setting('mata_uang') === 'IDR' ? 'selected' : '' }}>IDR (Rp)</option>
                            <option value="USD" {{ $user->setting('mata_uang') === 'USD' ? 'selected' : '' }}>USD ($)</option>
                        </select>
                    </div>
                </div>
                <div class="rk-field">
                    <label>Kemasan Default</label>
                    <select name="opsi_kemasan" class="rk-input">
                        @foreach (\App\Models\Transaction::PACKAGING_OPTIONS as $key => $opt)
                        <option value="{{ $key }}" {{ $user->setting('opsi_kemasan') === $key ? 'selected' : '' }}>{{ $opt['label'] }}</option>
                        @endforeach
                    </select>
                </div>
                @foreach (['notif_status_pesanan' => 'Notifikasi status pesanan', 'notif_promo_eco' => 'Info promo eco', 'notif_pesan' => 'Notifikasi pesan', 'notif_newsletter' => 'Newsletter', 'tampilkan_toko' => 'Tampilkan toko ke publik', 'two_factor_enabled' => 'Aktifkan 2FA (preferensi)'] as $k => $lbl)
                <label style="display:block;margin-bottom:6px;"><input type="checkbox" name="{{ $k }}" value="1" {{ $user->setting($k) ? 'checked' : '' }}> {{ $lbl }}</label>
                @endforeach
                <button type="submit" class="rk-btn" style="margin-top:8px;">Simpan Preferensi</button>
            </form>
        </div>
    </div>
</div>
@elseif ($tab === 'bahasa')
<div class="rk-card" style="max-width:480px;">
    <h3 style="margin-top:0;">Pengaturan Bahasa</h3>
    <form action="{{ route('language.update') }}" method="POST">
        @csrf @method('PUT')
        <div class="rk-field">
            <label><input type="radio" name="locale" value="id" {{ $user->language === 'id' ? 'checked' : '' }}> Bahasa Indonesia (ID)</label>
            <label><input type="radio" name="locale" value="en" {{ $user->language === 'en' ? 'checked' : '' }}> English (EN)</label>
        </div>
        <button type="submit" class="rk-btn">Simpan Bahasa</button>
    </form>
</div>
@else
<div class="rk-card">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
        <h3 style="margin:0;">Notifikasi</h3>
        <form action="{{ route('notifications.read') }}" method="POST">@csrf<button type="submit" class="rk-btn rk-btn-outline rk-btn-sm">Tandai Dibaca</button></form>
    </div>
    @forelse ($notifications as $n)
    <div style="padding:12px;border-bottom:1px solid var(--rk-border);background:{{ $n->is_read ? '#fff' : 'var(--rk-bg)' }};">
        <strong>{{ $n->title }}</strong>
        <span class="rk-muted" style="float:right;">{{ \Carbon\Carbon::parse($n->created_at)->translatedFormat('d M Y H:i') }}</span>
        <p style="margin:4px 0 0;">{{ $n->message }}</p>
        @if ($n->reason)<p style="margin:4px 0 0;color:var(--rk-danger);font-size:14px;"><strong>Alasan:</strong> {{ $n->reason }}</p>@endif
    </div>
    @empty
    <p class="rk-muted" style="margin:0;">Belum ada notifikasi.</p>
    @endforelse
</div>
@endif
@endsection