@extends('layouts.app')
@section('title', $product->name . ' - ReKarya')

@section('content')
@php $rule = $product->discountRule(); @endphp

<a href="{{ route('home') }}" class="rk-btn rk-btn-outline rk-btn-sm">← Kembali</a>

<div class="rk-card rk-row" style="margin-top:12px;">
    <div style="flex:1;min-width:260px;">
        <div class="rk-prod-img" style="height:300px;border-radius:10px;">
            @if (count($product->all_images))
            <img id="mainImg" src="{{ $product->all_images[0] }}" alt="{{ $product->name }}">
            @else
            <img src="{{ asset('images/logo.png') }}" alt="ReKarya" style="width:90px;height:90px;object-fit:contain;opacity:.45;">
            @endif
        </div>
        @if (count($product->all_images) > 1)
        <div style="display:flex;gap:8px;margin-top:10px;flex-wrap:wrap;">
            @foreach ($product->all_images as $img)
            <img src="{{ $img }}" onclick="document.getElementById('mainImg').src=this.src"
                style="width:62px;height:62px;object-fit:cover;border-radius:8px;cursor:pointer;border:1px solid var(--rk-border);">
            @endforeach
        </div>
        @endif
    </div>

    <div style="flex:1.2;min-width:280px;">
        <span class="rk-status">{{ $product->category_label }} · {{ $product->waste_type }}</span>
        @if ($product->status !== 'approved')<span class="rk-status {{ $product->status }}">{{ strtoupper($product->status) }}</span>@endif
        <h1 style="margin:8px 0 4px;">{{ $product->name }}</h1>
        <p class="rk-muted" style="margin:0 0 12px;">
            Penjual: <strong>{{ $product->seller->username ?? 'Tidak aktif' }}</strong> ·
            ★ {{ $product->reviews_avg_rating ? number_format($product->reviews_avg_rating, 1) : 'Baru' }}
            (<a href="{{ route('products.reviews', $product->id) }}">{{ $product->reviews_count }} ulasan</a>) ·
            Terjual: <strong>{{ $product->sold_count }}</strong> · Stok: <strong>{{ $product->stock }}</strong>
        </p>

        <div class="rk-price" style="font-size:28px;">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
        @if ($rule['percent'] > 0 && $rule['min_qty'] > 0)
        <p class="rk-muted" style="margin:4px 0 12px;">
            Diskon <strong>{{ $rule['percent'] }}%</strong> otomatis untuk pembelian minimal <strong>{{ $rule['min_qty'] }} pcs</strong>.
        </p>
        @endif

        <p style="white-space:pre-line;">{{ $product->description }}</p>

        @auth
        @if ($product->status === 'approved' && $product->user_id !== auth()->id() && $product->stock > 0)
        <form action="{{ route('cart.add', $product->id) }}" method="POST" style="margin-top:16px;padding-top:16px;border-top:1px solid var(--rk-border);">
            @csrf
            <div class="rk-row" style="gap:12px;">
                <div class="rk-field" style="width:110px;">
                    <label>Jumlah</label>
                    <input type="number" name="qty" value="1" min="1" max="{{ $product->stock }}" class="rk-input">
                </div>
                <div class="rk-field" style="flex:1;min-width:190px;">
                    <label>Opsi Kemasan</label>
                    <select name="packaging" class="rk-input">
                        @foreach (\App\Models\Transaction::PACKAGING_OPTIONS as $key => $opt)
                        <option value="{{ $key }}">{{ $opt['label'] }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div style="display:flex;gap:10px;flex-wrap:wrap;">
                <button type="submit" name="action_type" value="cart" class="rk-btn rk-btn-outline">+ Keranjang</button>
                <button type="submit" name="action_type" value="buy" class="rk-btn">Beli Sekarang</button>
                <a href="{{ route('home') }}" class="rk-btn rk-btn-outline">Kembali</a>
            </div>
        </form>
        @endif
        @else
        <p style="margin-top:16px;"><a href="{{ route('login') }}" class="rk-btn">Login untuk Membeli</a></p>
        @endauth
    </div>
</div>

<div class="rk-card" style="margin-top:20px;">
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;">
        <h3 style="margin:0;">Ulasan Pembeli ({{ $product->reviews_count }})</h3>
        <div style="display:flex;gap:8px;">
            <a href="{{ route('products.reviews', $product->id) }}" class="rk-btn rk-btn-outline rk-btn-sm">Lihat Semua</a>
            @auth<a href="{{ route('products.reviews.create', $product->id) }}" class="rk-btn rk-btn-sm">Tulis Ulasan</a>@endauth
        </div>
    </div>
    @forelse ($product->reviews->take(3) as $rev)
    <div style="padding:12px 0;border-bottom:1px solid var(--rk-border);">
        <strong>{{ $rev->reviewer_display_name }}</strong>
        @if ($rev->is_verified)<span class="rk-status approved">Terverifikasi</span>@endif
        · {{ str_repeat('★', $rev->rating) }}
        <p style="margin:4px 0 0;">{{ $rev->comment }}</p>
    </div>
    @empty
    <p class="rk-muted" style="margin-bottom:0;">Belum ada ulasan untuk produk ini.</p>
    @endforelse
</div>

@if ($relatedProducts->isNotEmpty())
<h3 style="margin:24px 0 12px;">Produk Terkait</h3>
<div class="rk-grid">
    @foreach ($relatedProducts as $rel)
    <a href="{{ route('products.show', $rel->id) }}" class="rk-card rk-prod-card">
        <div class="rk-prod-img" style="height:140px;">
            @if ($rel->image_url)
            <img src="{{ $rel->image_url }}" alt="{{ $rel->name }}">
            @else
            <img src="{{ asset('images/logo.png') }}" alt="ReKarya" style="width:48px;height:48px;object-fit:contain;opacity:.45;">
            @endif
        </div>
        <div class="rk-prod-body">
            <strong>{{ $rel->name }}</strong>
            <span class="rk-price">Rp {{ number_format($rel->price, 0, ',', '.') }}</span>
        </div>
    </a>
    @endforeach
</div>
@endif
@endsection