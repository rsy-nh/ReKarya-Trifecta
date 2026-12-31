@extends('layouts.app')
@section('title', $tab === 'cart' ? 'Keranjang - ReKarya' : 'Pesanan Saya - ReKarya')

@section('content')
<div class="rk-tabs">
    <a href="{{ route('cart.index') }}" class="rk-chip {{ $tab === 'cart' ? 'active' : '' }}">Keranjang Belanja</a>
    <a href="{{ route('orders.index') }}" class="rk-chip {{ $tab === 'orders' ? 'active' : '' }}">Pesanan Saya</a>
</div>

@if ($tab === 'cart')
@if ($cartItems->isEmpty())
<div class="rk-card" style="text-align:center;padding:36px;">
    <p class="rk-muted">Keranjang kamu masih kosong.</p>
    <a href="{{ route('home') }}" class="rk-btn">Kembali ke Katalog</a>
</div>
@else
<div class="rk-row">
    <div class="rk-card rk-col" style="flex:1.6;">
        <h3 style="margin-top:0;">Item di Keranjang</h3>
        <div class="rk-table-wrap">
            <table class="rk-table">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Diskon</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($cartItems as $item)
                    <tr>
                        <td><strong>{{ $item->name }}</strong><br><span class="rk-muted">{{ $item->seller_username }} · Stok: {{ $item->stock }}</span></td>
                        <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                        <td>
                            <form action="{{ route('cart.update', $item->cart_id) }}" method="POST" style="display:flex;gap:4px;">
                                @csrf @method('PATCH')
                                <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $item->stock }}" class="rk-input" style="width:70px;padding:4px 8px;">
                                <button type="submit" class="rk-btn rk-btn-outline rk-btn-sm">Ubah</button>
                            </form>
                        </td>
                        <td style="color:var(--rk-primary);font-weight:700;">{{ $item->item_discount > 0 ? '-Rp ' . number_format($item->item_discount, 0, ',', '.') : '-' }}</td>
                        <td>
                            <form action="{{ route('cart.destroy', $item->cart_id) }}" method="POST">
                                @csrf @method('DELETE')
                                <button type="submit" class="rk-btn rk-btn-danger rk-btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="rk-card rk-col" style="min-width:280px;">
        <h3 style="margin-top:0;">Ringkasan &amp; Checkout</h3>
        <p style="display:flex;justify-content:space-between;margin:5px 0;"><span>Subtotal</span><strong>Rp {{ number_format($cartSubtotal, 0, ',', '.') }}</strong></p>
        <p style="display:flex;justify-content:space-between;margin:5px 0;color:var(--rk-primary);"><span>Diskon Kategori</span><strong>-Rp {{ number_format($cartDiscount, 0, ',', '.') }}</strong></p>
        <p style="display:flex;justify-content:space-between;margin:5px 0;"><span>Biaya Kemasan</span><strong id="packFeeText">Rp 0</strong></p>
        <p style="display:flex;justify-content:space-between;margin:5px 0;color:var(--rk-primary);"><span>Potongan Poin</span><strong id="pointDiscText">-Rp 0</strong></p>
        <p style="display:flex;justify-content:space-between;margin:10px 0;padding-top:8px;border-top:1px solid var(--rk-border);font-size:18px;">
            <span>Total Bayar</span><strong class="rk-price" id="grandTotalText">Rp {{ number_format(max(0, $cartSubtotal - $cartDiscount), 0, ',', '.') }}</strong>
        </p>

        <form action="{{ route('checkout') }}" method="POST" style="margin-top:12px;">
            @csrf
            <div class="rk-field">
                <label>Opsi Kemasan</label>
                <select name="packaging_option" id="packSelect" class="rk-input" onchange="hitungTotal()">
                    @foreach (\App\Models\Transaction::PACKAGING_OPTIONS as $key => $opt)
                    <option value="{{ $key }}" data-fee="{{ $opt['fee'] }}" {{ $user->setting('opsi_kemasan') === $key ? 'selected' : '' }}>{{ $opt['label'] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="rk-field">
                <label>Metode Pembayaran</label>
                <select name="payment_method" class="rk-input">
                    @foreach (\App\Models\Transaction::PAYMENT_METHODS as $key => $lbl)
                    <option value="{{ $key }}">{{ $lbl }}</option>
                    @endforeach
                </select>
            </div>
            <div class="rk-field">
                <label>Tukar Poin Eco (saldo: {{ $user->eco_points }}, 1 poin = Rp 100)</label>
                <input type="number" name="use_points" id="pointsInput" value="0" min="0" max="{{ $user->eco_points }}" class="rk-input" oninput="hitungTotal()">
            </div>
            <div style="display:flex;gap:8px;flex-wrap:wrap;">
                <button type="submit" class="rk-btn" style="flex:1;">Checkout</button>
                <a href="{{ route('home') }}" class="rk-btn rk-btn-outline">Kembali</a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    const baseAmount = {
        {
            max(0, $cartSubtotal - $cartDiscount)
        }
    };
    const maxUserPoints = {
        {
            (int) $user - > eco_points
        }
    };
    const rp = (n) => 'Rp ' + Number(n).toLocaleString('id-ID');

    function hitungTotal() {
        const pack = document.getElementById('packSelect');
        const fee = Number(pack.options[pack.selectedIndex].dataset.fee || 0);
        const beforePts = Math.max(0, baseAmount + fee);
        const pts = Math.min(Math.max(0, Number(document.getElementById('pointsInput').value || 0)), Math.min(maxUserPoints, Math.floor(beforePts / 100)));
        document.getElementById('packFeeText').textContent = rp(fee);
        document.getElementById('pointDiscText').textContent = '-' + rp(pts * 100);
        document.getElementById('grandTotalText').textContent = rp(Math.max(0, beforePts - pts * 100));
    }
    hitungTotal();
</script>
@endpush
@endif
@else
@forelse ($orders as $order)
<div class="rk-card" style="margin-bottom:14px;">
    <div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:8px;border-bottom:1px solid var(--rk-border);padding-bottom:8px;">
        <div><strong>{{ $order->invoice_code }}</strong> · <span class="rk-muted">{{ $order->created_at->translatedFormat('d M Y H:i') }} WIB</span></div>
        <span class="rk-status {{ $order->status }}">{{ str_replace('_', ' ', ucfirst($order->status)) }}</span>
    </div>
    @foreach ($order->items as $it)
    <div style="display:flex;justify-content:space-between;align-items:center;padding:8px 0;border-bottom:1px solid #EEF5F1;gap:8px;flex-wrap:wrap;">
        <div>
            <strong>{{ $it->product_name_snapshot }}</strong> × {{ $it->quantity }}
            <span class="rk-muted">(Rp {{ number_format($it->price_snapshot, 0, ',', '.') }})</span>
            <span class="rk-status">{{ $it->fulfillment_status }}</span>
        </div>
        @if ($it->product_id)<a href="{{ route('products.reviews.create', $it->product_id) }}" class="rk-btn rk-btn-outline rk-btn-sm">Beri Ulasan</a>@endif
    </div>
    @endforeach
    <div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:8px;margin-top:8px;">
        <span class="rk-muted">
            Metode: {{ strtoupper($order->payment_method) }} · Kemasan: {{ str_replace('_', ' ', $order->packaging_option) }}
            @if ($order->discount_amount > 0) · Diskon: -Rp {{ number_format($order->discount_amount, 0, ',', '.') }} @endif
            @if ($order->eco_points_earned > 0) · +{{ $order->eco_points_earned }} Poin Eco @endif
        </span>
        <strong class="rk-price">Total Bayar: Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong>
    </div>
</div>
@empty
<div class="rk-card" style="text-align:center;padding:36px;">
    <p class="rk-muted" style="margin:0;">Belum ada riwayat pesanan.</p>
</div>
@endforelse
@endif
@endsection