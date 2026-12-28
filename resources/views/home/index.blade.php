@extends('layouts.app')

@section('title', 'ReKarya — Pasar Kreasi & Bahan Olahan Daur Ulang')

@section('content')
<main class="rk-main">

    @auth
        <!-- Banner Selamat Datang (Sesudah Login — Tanpa Poin Eco) -->
        <section class="hero-welcome">
            <div class="hero-welcome-copy">
                <h1>Selamat Datang, {{ auth()->user()->username }}!</h1>
                <p>Temukan bahan olahan daur ulang berkualitas dan kreasi upcycling terbaik untuk mendukung bumi.</p>
            </div>
        </section>
    @else
        <!-- Hero Banner (Sebelum Login) -->
        <section class="hero-guest">
            <div class="hero-guest-copy">
                <h1>Ubah Limbah Menjadi Karya Berharga</h1>
                <p>Pasar Khusus Bahan Hasil Olahan Daur Ulang &amp; Produk Kerajinan Upcycling</p>
                <a href="#katalog" class="btn-cta">Jelajahi Produk</a>
            </div>
        </section>
    @endauth

    <!-- Filter Kategori & Jenis Limbah -->
    <nav class="filter-bar" aria-label="Filter kategori produk">
        <a href="{{ route('home', array_filter(['q' => $searchQuery ?? null])) }}" class="chip {{ !$kategoriAktif && !$limbahAktif ? 'active' : '' }}">Semua</a>
        <a href="{{ route('home', array_filter(['kategori' => 'bahan_olahan', 'q' => $searchQuery ?? null])) }}" class="chip {{ $kategoriAktif === 'bahan_olahan' ? 'active' : '' }}">Bahan Olahan</a>
        <a href="{{ route('home', array_filter(['kategori' => 'kreasi_jadi', 'q' => $searchQuery ?? null])) }}" class="chip {{ $kategoriAktif === 'kreasi_jadi' ? 'active' : '' }}">Kreasi Jadi</a>

        @foreach ($validWasteTypes as $waste)
            <a
                href="{{ route('home', array_filter(['limbah' => $waste, 'q' => $searchQuery ?? null])) }}"
                class="chip {{ $limbahAktif === $waste ? 'active' : '' }}"
            >
                {{ $waste }}
            </a>
        @endforeach
    </nav>

    <div class="section-head" id="katalog">
        <h2>
            @auth
                Rekomendasi untuk Kamu
            @else
                Katalog Produk Terverifikasi
            @endauth
        </h2>
        @if ($products->isNotEmpty())
            <span>Menampilkan {{ $products->count() }} produk tersedia</span>
        @endif
    </div>

    <!-- Card produk hanya dirender jika ada data produk approved di database -->
    @if ($products->isNotEmpty())
        <section class="product-grid">
            @foreach ($products as $product)
                @php
                    $imagePath = $product->primaryImage?->image_path;
                    $imageUrl = null;

                    if ($imagePath && file_exists(public_path($imagePath))) {
                        $imageUrl = asset($imagePath);
                    } elseif ($imagePath && \Illuminate\Support\Facades\Storage::disk('public')->exists($imagePath)) {
                        $imageUrl = asset('storage/' . $imagePath);
                    }
                @endphp

                <a href="{{ route('products.show', $product->id) }}" class="product-card">
                    <div class="product-thumb">
                        @if ($imageUrl)
                            <img src="{{ $imageUrl }}" alt="{{ $product->name }}">
                        @else
                            @switch($product->waste_type)
                                @case('Kertas & Karton')
                                    <svg viewBox="0 0 420 215" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                        <rect width="420" height="215" fill="#E8F0EA" />
                                        <ellipse cx="210" cy="188" rx="132" ry="12" fill="#0D4271" fill-opacity="0.08" />
                                        <g transform="rotate(-8 210 108)">
                                            <rect x="132" y="38" width="138" height="132" rx="4" fill="#DFD5C2" stroke="#C6B89E" stroke-width="1.5" />
                                        </g>
                                        <rect x="140" y="34" width="142" height="138" rx="4" fill="#FAF5EA" stroke="#D5C8B1" stroke-width="1.5" />
                                        <path d="M202 92C202 84 210 78 220 78C220 88 213 98 205 100C203 98 202 95 202 92Z" fill="#67BC8C" fill-opacity="0.6" />
                                    </svg>
                                    @break
                                @case('Kain Perca')
                                    <svg viewBox="0 0 420 215" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                        <rect width="420" height="215" fill="#E6F0F2" />
                                        <path d="M174 82C174 34 246 34 246 82" fill="none" stroke="#0D4271" stroke-width="8.5" stroke-linecap="round" />
                                        <rect x="144" y="76" width="132" height="106" rx="6" fill="#0D4271" />
                                        <rect x="144" y="76" width="44" height="53" fill="#226D7F" />
                                        <rect x="188" y="76" width="44" height="53" fill="#67BC8C" fill-opacity="0.88" />
                                        <rect x="232" y="76" width="44" height="53" fill="#185168" />
                                        <rect x="144" y="129" width="66" height="53" fill="#467C93" />
                                        <rect x="210" y="129" width="66" height="53" fill="#226D7F" />
                                    </svg>
                                    @break
                                @case('Kaca & Logam')
                                    <svg viewBox="0 0 420 215" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                        <rect width="420" height="215" fill="#0D2B45" />
                                        <circle cx="210" cy="120" r="76" fill="#F4C95D" fill-opacity="0.18" />
                                        <rect x="193" y="36" width="34" height="17" rx="4" fill="#C69C6D" />
                                        <path d="M195 79L172 102V172C172 178 177 183 183 183H237C243 183 248 178 248 172V102L225 79Z" fill="#67BC8C" fill-opacity="0.3" stroke="#D1F0DF" stroke-width="2" />
                                        <circle cx="196" cy="134" r="5" fill="#FFE699" />
                                        <circle cx="222" cy="116" r="4.5" fill="#FFE699" />
                                        <circle cx="212" cy="154" r="4" fill="#FFE699" />
                                    </svg>
                                    @break
                                @case('Kayu & Organik')
                                    <svg viewBox="0 0 420 215" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                        <rect width="420" height="215" fill="#F0EFE9" />
                                        <polygon points="88,116 164,58 332,58 268,116" fill="#CFA371" stroke="#9A7044" stroke-width="2" />
                                        <polygon points="88,116 268,116 268,154 88,154" fill="#B18150" stroke="#855C34" stroke-width="2" />
                                        <polygon points="268,116 332,58 332,96 268,154" fill="#8E6338" stroke="#6E4A27" stroke-width="2" />
                                        <rect x="150" y="128" width="58" height="12" rx="6" fill="#6E4A27" />
                                    </svg>
                                    @break
                                @default
                                    <svg viewBox="0 0 420 215" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                        <rect width="420" height="215" fill="#E3F2EA" />
                                        <rect x="118" y="54" width="184" height="114" rx="10" fill="#FFFFFF" stroke="#226D7F" stroke-width="2.5" />
                                        <polygon points="136,76 168,68 162,98" fill="#67BC8C" />
                                        <polygon points="184,78 214,68 206,102" fill="#226D7F" />
                                        <polygon points="228,80 264,70 256,104" fill="#0D4271" />
                                        <polygon points="196,122 232,112 222,148" fill="#E6A817" />
                                    </svg>
                            @endswitch
                        @endif

                        @auth
                            <!-- Overlay Hover Tambah ke Keranjang -->
                            <div class="product-hover-overlay">
                                <div class="hover-cart-icon">
                                    <svg width="46" height="46" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="9" cy="21" r="1" />
                                        <circle cx="20" cy="21" r="1" />
                                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6" />
                                    </svg>
                                    <span>Lihat &amp; Tambah</span>
                                </div>
                            </div>
                        @endauth
                    </div>

                    <div class="product-body">
                        <div class="product-meta">
                            <span class="seller-name">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="#226D7F" aria-hidden="true">
                                    <path d="M12 12a5 5 0 1 0-5-5 5 5 0 0 0 5 5Zm0 2c-5 0-9 2.5-9 5.5V21h18v-1.5C21 16.5 17 14 12 14Z" />
                                </svg>
                                {{ $product->seller?->username ?? 'Penjual' }}
                            </span>

                            <span class="rating-text">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="#E6A817" aria-hidden="true">
                                    <path d="M12 2l3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21 7 14.2 2 9.3l6.9-1z" />
                                </svg>
                                @if ($product->reviews_count > 0)
                                    {{ number_format($product->reviews_avg_rating, 1) }}
                                @else
                                    Baru
                                @endif
                                <span class="rating-sold">({{ $product->sold_count }} terjual)</span>
                            </span>
                        </div>

                        <div class="product-title">{{ $product->name }}</div>

                        <div class="product-bottom">
                            <div class="product-price">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                            <span class="cat-badge {{ $product->category === 'bahan_olahan' ? 'cat-bahan' : 'cat-kreasi' }}">
                                {{ $product->category_label }}
                            </span>
                        </div>
                    </div>
                </a>
            @endforeach
        </section>
    @else
        <div class="empty-state">
            @if ($kategoriAktif || $limbahAktif || ($searchQuery ?? '') !== '')
                <h3>Belum ada produk yang cocok</h3>
                <p>Coba ubah kata kunci pencarian atau pilih kategori lain.</p>
            @else
                <h3>Belum ada produk di katalog</h3>
                <p>Card produk akan tampil otomatis setelah data produk berstatus <strong>approved</strong> ditambahkan ke database.</p>
            @endif
        </div>
    @endif

</main>
@endsection