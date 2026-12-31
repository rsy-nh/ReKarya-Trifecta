<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="stylesheet" href="{{ asset('css/rekarya-theme.css') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Store Saya — ReKarya</title>
    <style>
        body { margin: 0; font-family: system-ui, -apple-system, sans-serif; background: #EBF7F2; color: #1B3B4B; }
        .rk-top { background: #0D4565; padding: 14px 32px; display: flex; align-items: center; justify-content: space-between; color: #fff; }
        .rk-top a.brand { color: #fff; text-decoration: none; font-weight: 800; font-size: 20px; }
        .rk-top a.brand span { color: #67BC8C; }
        .wrap { max-width: 960px; margin: 32px auto; padding: 0 20px; }
        .head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 18px; flex-wrap: wrap; gap: 12px; }
        h1 { margin: 0; color: #0D4565; font-size: 24px; }
        .back-link { display: inline-block; margin-bottom: 14px; color: #16656E; text-decoration: none; font-weight: 700; font-size: 13.5px; }
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 14px; margin-bottom: 20px; }
        .stat-card { background: #fff; border: 1px solid #D4E6DD; border-radius: 14px; padding: 18px; }
        .stat-label { font-size: 12.5px; color: #5C727E; font-weight: 600; }
        .stat-val { font-size: 22px; color: #0D4565; font-weight: 800; margin-top: 4px; }
        .card { background: #fff; border: 1px solid #D4E6DD; border-radius: 16px; padding: 24px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 16px; }
        .prod { border: 1px solid #E5EFEA; border-radius: 12px; padding: 14px; }
        .prod-name { font-weight: 700; color: #0D4565; margin-bottom: 6px; }
        .prod-price { color: #16656E; font-weight: 800; font-size: 14.5px; }
        .prod-stock { font-size: 12px; color: #5C727E; margin-top: 4px; }
        .empty { text-align: center; padding: 36px 20px; color: #5C727E; }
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
        <div class="head">
            <div>
                <h1>Store: {{ $user->username }}</h1>
            </div>
        </div>

        <div class="stats">
            <div class="stat-card">
                <div class="stat-label">Total Produk</div>
                <div class="stat-val">{{ $products->count() }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Status Toko</div>
                <div class="stat-val" style="color: #16656E;">Aktif</div>
            </div>
        </div>

        <div class="card">
            @if ($products->isEmpty())
                <div class="empty">
                    <p>Anda belum menambahkan produk daur ulang di toko ini.</p>
                </div>
            @else
                <div class="grid">
                    @foreach ($products as $product)
                        <div class="prod">
                            <div class="prod-name">{{ $product->name ?? 'Produk Tanpa Nama' }}</div>
                            <div class="prod-price">Rp {{ number_format($product->price ?? 0, 0, ',', '.') }}</div>
                            <div class="prod-stock">Stok: {{ $product->stock ?? 0 }} unit</div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </main>
</body>
</html>