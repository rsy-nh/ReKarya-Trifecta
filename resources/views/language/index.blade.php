<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="stylesheet" href="{{ asset('css/rekarya-theme.css') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Bahasa — ReKarya</title>
    <style>
        body { margin: 0; font-family: system-ui, -apple-system, sans-serif; background: #EBF7F2; color: #1B3B4B; }
        .rk-top { background: #0D4565; padding: 14px 32px; display: flex; align-items: center; justify-content: space-between; color: #fff; }
        .rk-top a.brand { color: #fff; text-decoration: none; font-weight: 800; font-size: 20px; }
        .rk-top a.brand span { color: #67BC8C; }
        .wrap { max-width: 600px; margin: 32px auto; padding: 0 20px; }
        .card { background: #fff; border: 1px solid #D4E6DD; border-radius: 16px; padding: 24px; box-shadow: 0 4px 16px rgba(13,69,101,0.06); }
        h1 { margin: 0 0 6px; color: #0D4565; font-size: 24px; }
        p.sub { margin: 0 0 20px; color: #5C727E; font-size: 14px; }
        .back-link { display: inline-block; margin-bottom: 14px; color: #16656E; text-decoration: none; font-weight: 700; font-size: 13.5px; }
        .lang-opt { display: flex; align-items: center; gap: 12px; padding: 14px; border: 1.5px solid #D4E6DD; border-radius: 12px; margin-bottom: 12px; cursor: pointer; }
        .lang-opt.active { border-color: #16656E; background: #F0FAF5; }
        .btn { background: #16656E; color: #fff; border: none; padding: 10px 18px; border-radius: 10px; font-weight: 700; cursor: pointer; margin-top: 8px; }
        .alert-ok { background: #D8F0E5; color: #0D4565; padding: 12px 16px; border-radius: 10px; margin-bottom: 16px; font-size: 13.5px; font-weight: 600; }
    </style>
</head>
<body>
    <header class="rk-navbar">
    <a href="{{ route('home') }}" class="rk-brand">
        <div class="rk-logo-tile">
            @php $logoFile = 'images/logo-rekarya.png'; @endphp
            @if (file_exists(public_path($logoFile)))
                <img src="{{ asset($logoFile) }}" alt="Logo ReKarya" class="rk-logo-img">
            @else
                <svg class="rk-logo-img" viewBox="15 9 35 47" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="M19.2 39.0 C14.0 29.0 20.5 20.5 32.2 18.0 C38.5 16.6 43.0 14.0 46.5 10.2 C42.5 15.0 36.5 19.2 29.8 24.5 C24.5 28.8 21.0 33.8 19.2 39.0 Z" fill="#67BC8C" />
                    <path d="M46.5 10.2 C51.0 22.0 47.0 36.5 36.5 41.8 C31.2 44.5 25.5 44.0 22.2 44.0 C21.2 47.2 21.2 50.8 21.2 53.6 C19.6 54.6 18.2 54.6 18.2 53.6 C18.2 49.0 19.2 43.8 22.2 38.8 C26.8 31.2 33.8 24.2 40.8 19.2 C42.8 17.6 44.8 15.0 46.5 10.2 Z" fill="#226D7F" />
                    <path d="M25.2 37.5 C30.2 31.0 36.8 24.5 43.2 18.8 C44.0 27.5 39.2 35.8 32.5 38.6 C29.2 39.8 26.8 39.0 25.2 37.5 Z" fill="#67BC8C" />
                </svg>
            @endif
        </div>
        <span class="rk-brand-name">Re<span>Karya</span></span>
    </a>

    <x-profile-dropdown />
</header>

    <main class="wrap">
        <a href="{{ route('home') }}" class="back-link">&larr; Kembali ke Beranda</a>
        <h1>Bahasa Aplikasi</h1>
        <p class="sub">Pilih bahasa tampilan yang ingin Anda gunakan di ReKarya.</p>

        @if (session('success'))
            <div class="alert-ok">{{ session('success') }}</div>
        @endif

        <div class="card">
            <form action="{{ route('language.update') }}" method="POST">
                @csrf
                @method('PUT')
                <label class="lang-opt {{ $currentLocale === 'id' ? 'active' : '' }}">
                    <input type="radio" name="locale" value="id" {{ $currentLocale === 'id' ? 'checked' : '' }}>
                    <div>
                        <strong>Bahasa Indonesia (ID)</strong>
                        <div style="font-size: 12.5px; color: #5C727E;">Tampilan default ReKarya</div>
                    </div>
                </label>

                <label class="lang-opt {{ $currentLocale === 'en' ? 'active' : '' }}">
                    <input type="radio" name="locale" value="en" {{ $currentLocale === 'en' ? 'checked' : '' }}>
                    <div>
                        <strong>English (EN)</strong>
                        <div style="font-size: 12.5px; color: #5C727E;">International display language</div>
                    </div>
                </label>

                <button type="submit" class="btn">Simpan Bahasa</button>
            </form>
        </div>
    </main>
</body>
</html>