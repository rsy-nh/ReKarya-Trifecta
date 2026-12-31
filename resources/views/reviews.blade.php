@extends('layouts.app')
@section('title', 'Ulasan - ' . $product->name)

@section('content')
<a href="{{ route('products.show', $product->id) }}" class="rk-btn rk-btn-outline rk-btn-sm">← Kembali ke {{ $product->name }}</a>

<div class="rk-card rk-row" style="margin-top:12px;align-items:center;">
    <div style="text-align:center;min-width:140px;">
        <div style="font-size:44px;font-weight:800;color:var(--rk-primary);">{{ number_format($avgRating, 1) }}</div>
        <div>dari 5 · {{ $totalReviews }} ulasan</div>
    </div>
    <div style="flex:1;min-width:220px;">
        @for ($s = 5; $s >= 1; $s--)
        <div style="display:flex;align-items:center;gap:8px;font-size:14px;">
            <span style="width:32px;">{{ $s }} ★</span>
            <div style="flex:1;background:var(--rk-bg);height:8px;border-radius:99px;overflow:hidden;">
                <div style="width:{{ $distribution[$s]['percent'] }}%;background:var(--rk-accent);height:100%;"></div>
            </div>
            <span style="width:34px;text-align:right;">{{ $distribution[$s]['count'] }}</span>
        </div>
        @endfor
    </div>
    @auth
    <a href="{{ $showForm ? route('products.reviews', $product->id) : route('products.reviews.create', $product->id) }}" class="rk-btn">
        {{ $showForm ? 'Lihat Daftar Ulasan' : 'Tulis Ulasan (+Poin Eco)' }}
    </a>
    @endauth
</div>

@if ($showForm && auth()->check())
<div class="rk-card rk-row" style="margin-top:18px;">
    <form action="{{ route('products.reviews.store', $product->id) }}" method="POST" enctype="multipart/form-data" style="flex:1.5;min-width:280px;">
        @csrf
        <h3 style="margin-top:0;">Tulis Ulasan Produk</h3>
        @if ($orderCode)<p class="rk-muted">Pesanan terverifikasi: <strong>{{ $orderCode }}</strong></p>@endif
        <div class="rk-row" style="gap:10px;">
            @foreach (['rating_quality' => 'Kualitas (1-5)', 'rating_packaging' => 'Kemasan Eco (1-5)', 'rating_shipping' => 'Pengiriman (1-5)'] as $field => $lbl)
            <div class="rk-field" style="flex:1;min-width:120px;">
                <label>{{ $lbl }}</label>
                <select name="{{ $field }}" class="rk-input" required>
                    @for ($i = 5; $i >= 1; $i--)<option value="{{ $i }}">{{ $i }} ★</option>@endfor
                </select>
            </div>
            @endforeach
        </div>
        <div class="rk-field">
            <label>Tag Ulasan</label>
            <div style="display:flex;flex-wrap:wrap;gap:8px;">
                @foreach (\App\Models\Review::TAGS as $tag)
                <label style="font-weight:500;background:var(--rk-bg);padding:4px 10px;border-radius:99px;">
                    <input type="checkbox" name="tags[]" value="{{ $tag }}"> {{ $tag }}
                </label>
                @endforeach
            </div>
        </div>
        <div class="rk-field">
            <label>Komentar</label>
            <textarea name="comment" rows="3" class="rk-input" minlength="5" required>{{ old('comment') }}</textarea>
        </div>
        <div class="rk-row" style="gap:10px;">
            <div class="rk-field" style="flex:1;">
                <label>Foto (maks. 5, 2MB/foto)</label>
                <input type="file" name="photos[]" accept="image/*" multiple class="rk-input">
            </div>
            <div class="rk-field" style="flex:1;">
                <label>Video (opsional, maks. 20MB)</label>
                <input type="file" name="video" accept="video/mp4,video/webm,video/quicktime" class="rk-input">
            </div>
        </div>
        <div class="rk-field">
            <label style="font-weight:500;"><input type="checkbox" name="is_anonymous" value="1"> Samarkan nama saya (Anonim)</label>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
            <button type="submit" class="rk-btn">Kirim Ulasan (+20 s/d +50 Poin Eco)</button>
            <a href="{{ route('products.reviews', $product->id) }}" class="rk-btn rk-btn-outline">Kembali</a>
        </div>
    </form>

    <div style="flex:1;min-width:240px;background:var(--rk-bg);padding:16px;border-radius:10px;">
        <h4 style="margin-top:0;">Riwayat Ulasan Kamu</h4>
        <p class="rk-muted">{{ $userReviewCount }} ulasan · Rata-rata {{ number_format($userAvgRating, 1) }} ★</p>
        @forelse ($userHistory as $h)
        <div style="padding:8px 0;border-top:1px solid var(--rk-border);font-size:14px;">
            <strong>{{ $h->product->name ?? 'Produk' }}</strong> ({{ $h->rating }} ★)<br>
            <span class="rk-muted">{{ $h->comment }}</span>
        </div>
        @empty
        <p class="rk-muted">Belum ada riwayat ulasan.</p>
        @endforelse
    </div>
</div>
@endif

<div class="rk-chips">
    <a href="{{ route('products.reviews', ['id' => $product->id, 'sort' => $sort]) }}" class="rk-chip {{ !$selectedRating && !$hasPhoto ? 'active' : '' }}">Semua</a>
    @for ($s = 5; $s >= 1; $s--)
    <a href="{{ route('products.reviews', array_filter(['id' => $product->id, 'rating' => $s, 'foto' => $hasPhoto ? 1 : null, 'sort' => $sort])) }}" class="rk-chip {{ $selectedRating === $s ? 'active' : '' }}">{{ $s }} ★</a>
    @endfor
    <a href="{{ route('products.reviews', array_filter(['id' => $product->id, 'rating' => $selectedRating, 'foto' => $hasPhoto ? null : 1, 'sort' => $sort])) }}" class="rk-chip {{ $hasPhoto ? 'active' : '' }}">Dengan Foto ({{ $withPhotoCount }})</a>
    <select onchange="location.href=this.value" class="rk-chip">
        @foreach (['latest' => 'Terbaru', 'highest' => 'Rating Tertinggi', 'lowest' => 'Rating Terendah'] as $k => $lbl)
        <option value="{{ route('products.reviews', array_filter(['id' => $product->id, 'rating' => $selectedRating, 'foto' => $hasPhoto ? 1 : null, 'sort' => $k])) }}" {{ $sort === $k ? 'selected' : '' }}>{{ $lbl }}</option>
        @endforeach
    </select>
</div>

@forelse ($reviews as $rev)
<div class="rk-card" style="margin-bottom:12px;">
    <div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:6px;">
        <div>
            <strong>{{ $rev->reviewer_display_name }}</strong>
            @if ($rev->is_verified)<span class="rk-status approved">Pembeli Terverifikasi</span>@endif
            · {{ str_repeat('★', $rev->rating) }}
        </div>
        <span class="rk-muted">{{ $rev->created_at->translatedFormat('d M Y') }}</span>
    </div>
    @if ($rev->rating_quality || $rev->rating_packaging || $rev->rating_shipping)
    <div class="rk-muted" style="font-size:13px;margin-top:4px;">
        Kualitas: {{ $rev->rating_quality }}/5 · Kemasan Eco: {{ $rev->rating_packaging }}/5 · Pengiriman: {{ $rev->rating_shipping }}/5
    </div>
    @endif
    @if (!empty($rev->tags))
    <div style="margin-top:6px;display:flex;gap:6px;flex-wrap:wrap;">
        @foreach ($rev->tags as $t)<span class="rk-pill">{{ $t }}</span>@endforeach
    </div>
    @endif
    <p style="margin:8px 0;">{{ $rev->comment }}</p>
    @if (!empty($rev->photos))
    <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:8px;">
        @foreach ($rev->photos as $p)
        <a href="{{ asset($p) }}" target="_blank"><img src="{{ asset($p) }}" style="width:88px;height:88px;object-fit:cover;border-radius:8px;border:1px solid var(--rk-border);"></a>
        @endforeach
    </div>
    @endif
    @if ($rev->video)<video src="{{ asset($rev->video) }}" controls style="max-width:280px;border-radius:8px;margin-bottom:8px;"></video>@endif
    @auth
    <form action="{{ route('reviews.helpful', $rev->id) }}" method="POST" style="display:inline;">
        @csrf<button type="submit" class="rk-btn rk-btn-outline rk-btn-sm">👍 Membantu ({{ $rev->helpful_count }})</button>
    </form>
    @else
    <span class="rk-muted">👍 Membantu ({{ $rev->helpful_count }})</span>
    @endauth
</div>
@empty
<div class="rk-card" style="text-align:center;">
    <p class="rk-muted" style="margin:0;">Belum ada ulasan yang cocok.</p>
</div>
@endforelse
@endsection