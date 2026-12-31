@extends('layouts.app')
@section('title', 'ReKarya - Ubah Limbah Menjadi Karya Berharga')

@section('content')
<section class="rk-hero">
    <h1>Ubah Limbah Menjadi Karya Berharga</h1>
    <p>Temukan produk kerajinan dan bahan olahan daur ulang terverifikasi dari kreator ramah lingkungan, sekaligus kumpulkan Poin Eco di setiap transaksi.</p>
</section>

<div class="rk-chips">
    <a href="{{ route('home', array_filter(['limbah' => $limbahAktif, 'q' => $searchQuery])) }}" class="rk-chip {{ !$kategoriAktif ? 'active' : '' }}">Semua Kategori</a>
    @foreach (\App\Models\Product::CATEGORIES as $key => $label)
    <a href="{{ route('home', array_filter(['kategori' => $key, 'limbah' => $limbahAktif, 'q' => $searchQuery])) }}" class="rk-chip {{ $kategoriAktif === $key ? 'active' : '' }}">{{ $label }}</a>
    @endforeach
</div>

<div class="rk-chips" style="margin-top:-10px;">
    <a href="{{ route('home', array_filter(['kategori' => $kategoriAktif, 'q' => $searchQuery])) }}" class="rk-chip {{ !$limbahAktif ? 'active' : '' }}">Semua Limbah</a>
    @foreach (\App\Models\Product::WASTE_TYPES as $waste)
    <a href="{{ route('home', array_filter(['kategori' => $kategoriAktif, 'limbah' => $waste, 'q' => $searchQuery])) }}" class="rk-chip {{ $limbahAktif === $waste ? 'active' : '' }}">{{ $waste }}</a>
    @endforeach
</div>

@if ($products->isEmpty())
<div class="rk-card" style="text-align:center;padding:40px;">
    <p class="rk-muted" style="margin:0;">Belum ada produk terdaftar yang cocok dengan filter saat ini.</p>
</div>
@else
<div class="rk-grid">
    @foreach ($products as $p)
    <a href="{{ route('products.show', $p->id) }}" class="rk-card rk-prod-card">
        <div class="rk-prod-img">
            @if ($p->image_url)
            <img src="{{ $p->image_url }}" alt="{{ $p->name }}">
            @else
            <img src="{{ asset('images/logo.png') }}" alt="ReKarya" style="width:64px;height:64px;object-fit:contain;opacity:.45;">
            @endif
        </div>
        <div class="rk-prod-body">
            <span class="rk-muted">{{ $p->category_label }} · {{ $p->waste_type }}</span>
            <strong style="font-size:17px;">{{ $p->name }}</strong>
            <span class="rk-price">Rp {{ number_format($p->price, 0, ',', '.') }}</span>
            <div class="rk-muted" style="display:flex;justify-content:space-between;align-items:center;margin-top:4px;gap:6px;">
                <span style="display:inline-flex;align-items:center;gap:6px;">
                    @if ($p->seller->avatar_url)
                    <img src="{{ $p->seller->avatar_url }}" alt="Penjual" class="rk-avatar rk-avatar-sm">
                    @else
                    <span class="rk-avatar rk-avatar-sm">{{ strtoupper(substr($p->seller->username, 0, 1)) }}</span>
                    @endif
                    {{ $p->seller->username }}
                </span>
                <span>★ {{ $p->reviews_avg_rating ? number_format($p->reviews_avg_rating, 1) : 'Baru' }} ({{ $p->reviews_count }})</span>
            </div>
        </div>
    </a>
    @endforeach
</div>
@endif
@endsection