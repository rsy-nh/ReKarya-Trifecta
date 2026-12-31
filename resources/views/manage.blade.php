@extends('layouts.app')
@section('title', $tab === 'store' ? 'Toko Saya - ReKarya' : 'Panel Admin - ReKarya')

@section('content')
<div class="rk-tabs">
    <a href="{{ route('store.index') }}" class="rk-chip {{ $tab === 'store' ? 'active' : '' }}">Toko Saya</a>
    @if (auth()->user()->isAdmin())
    <a href="{{ route('admin.dashboard') }}" class="rk-chip {{ $tab === 'admin' ? 'active' : '' }}">Panel Admin</a>
    @endif
</div>

@if ($tab === 'store')
<div class="rk-row">
    <div class="rk-card rk-col">
        <h3 style="margin-top:0;">{{ $editing ? 'Edit Produk' : 'Tambah Produk Baru' }}</h3>
        <form action="{{ $editing ? route('store.products.update', $editing->id) : route('store.products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf @if ($editing) @method('PUT') @endif
            <div class="rk-field"><label>Nama Produk</label><input type="text" name="name" value="{{ old('name', $editing?->name) }}" class="rk-input" required></div>
            <div class="rk-row" style="gap:10px;">
                <div class="rk-field" style="flex:1;">
                    <label>Kategori</label>
                    <select name="category" class="rk-input">
                        @foreach (\App\Models\Product::CATEGORIES as $k => $lbl)
                        <option value="{{ $k }}" {{ old('category', $editing?->category) === $k ? 'selected' : '' }}>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="rk-field" style="flex:1;">
                    <label>Asal Limbah</label>
                    <select name="waste_type" class="rk-input">
                        @foreach (\App\Models\Product::WASTE_TYPES as $w)
                        <option value="{{ $w }}" {{ old('waste_type', $editing?->waste_type) === $w ? 'selected' : '' }}>{{ $w }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="rk-row" style="gap:10px;">
                <div class="rk-field" style="flex:1;"><label>Harga (Rp)</label><input type="number" name="price" value="{{ old('price', $editing ? (int) $editing->price : '') }}" min="1000" class="rk-input" required></div>
                <div class="rk-field" style="flex:1;"><label>Stok</label><input type="number" name="stock" value="{{ old('stock', $editing?->stock ?? 10) }}" min="0" class="rk-input" required></div>
            </div>
            <div class="rk-row" style="gap:10px;">
                <div class="rk-field" style="flex:1;"><label>Diskon (%) <small class="rk-muted">kosong = aturan kategori</small></label><input type="number" name="discount_percent" value="{{ old('discount_percent', $editing?->discount_percent) }}" min="0" max="90" class="rk-input"></div>
                <div class="rk-field" style="flex:1;"><label>Min. Qty Diskon</label><input type="number" name="discount_min_qty" value="{{ old('discount_min_qty', $editing?->discount_min_qty) }}" min="0" class="rk-input"></div>
            </div>
            <div class="rk-field"><label>Deskripsi</label><textarea name="description" rows="3" class="rk-input" required>{{ old('description', $editing?->description) }}</textarea></div>
            <div class="rk-field"><label>Foto Utama (maks. 2MB)</label><input type="file" name="image" accept="image/*" class="rk-input"></div>
            <div class="rk-field"><label>Foto Galeri (maks. 4)</label><input type="file" name="gallery[]" accept="image/*" multiple class="rk-input"></div>
            <div style="display:flex;gap:8px;">
                <button type="submit" class="rk-btn">{{ $editing ? 'Simpan Perubahan' : 'Kirim Verifikasi' }}</button>
                @if ($editing)<a href="{{ route('store.index') }}" class="rk-btn rk-btn-outline">Kembali</a>@endif
            </div>
        </form>
    </div>

    <div class="rk-col" style="flex:1.4;display:flex;flex-direction:column;gap:18px;">
        <div class="rk-card">
            <h3 style="margin-top:0;">Daftar Produk Saya ({{ $products->count() }})</h3>
            <div class="rk-table-wrap">
                <table class="rk-table">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($products as $p)
                        <tr>
                            <td><strong>{{ $p->name }}</strong>@if ($p->admin_note)<br><small style="color:var(--rk-danger);">Catatan: {{ $p->admin_note }}</small>@endif</td>
                            <td>Rp {{ number_format($p->price, 0, ',', '.') }}</td>
                            <td>{{ $p->stock }}</td>
                            <td><span class="rk-status {{ $p->status }}">{{ $p->status }}</span></td>
                            <td style="display:flex;gap:4px;">
                                <a href="{{ route('store.index', ['edit' => $p->id]) }}" class="rk-btn rk-btn-outline rk-btn-sm">Edit</a>
                                <form action="{{ route('store.products.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Hapus produk ini?')">
                                    @csrf @method('DELETE')<button type="submit" class="rk-btn rk-btn-danger rk-btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="rk-muted">Belum ada produk.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="rk-card">
            <h3 style="margin-top:0;">Pesanan Masuk ({{ $incomingOrders->count() }})</h3>
            <div class="rk-table-wrap">
                <table class="rk-table">
                    <thead>
                        <tr>
                            <th>Invoice</th>
                            <th>Produk</th>
                            <th>Qty</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($incomingOrders as $ord)
                        <tr>
                            <td>{{ $ord->transaction->invoice_code ?? '-' }}</td>
                            <td>{{ $ord->product_name_snapshot }}</td>
                            <td>{{ $ord->quantity }}</td>
                            <td>
                                <form action="{{ route('store.orders.status', $ord->id) }}" method="POST" style="display:flex;gap:4px;">
                                    @csrf @method('PATCH')
                                    <select name="fulfillment_status" class="rk-input" style="padding:4px;font-size:13px;">
                                        @foreach (['menunggu', 'diproses', 'dikirim', 'selesai', 'dibatalkan'] as $st)
                                        <option value="{{ $st }}" {{ $ord->fulfillment_status === $st ? 'selected' : '' }}>{{ $st }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="rk-btn rk-btn-sm">OK</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="rk-muted">Belum ada pesanan masuk.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@else
<div class="rk-card" style="margin-bottom:18px;">
    <h3 style="margin-top:0;">Verifikasi Produk Pending ({{ $pendingProducts->count() }})</h3>
    @forelse ($pendingProducts as $p)
    <div style="padding:12px 0;border-bottom:1px solid var(--rk-border);">
        <div style="display:flex;gap:14px;flex-wrap:wrap;align-items:center;">
            @if ($p->image_url)<img src="{{ $p->image_url }}" style="width:76px;height:76px;object-fit:cover;border-radius:8px;">@endif
            <div style="flex:1;min-width:220px;">
                <strong>{{ $p->name }}</strong> — Rp {{ number_format($p->price, 0, ',', '.') }}
                <div class="rk-muted">Penjual: {{ $p->seller->username ?? '-' }} · Asal Limbah: {{ $p->waste_type }}</div>
                <div style="font-size:14px;">{{ $p->description }}</div>
            </div>
        </div>
        <form action="{{ route('admin.products.verify', $p->id) }}" method="POST" style="display:flex;gap:8px;flex-wrap:wrap;margin-top:8px;">
            @csrf @method('PATCH')
            <input type="text" name="reason" placeholder="Alasan (wajib jika menolak)" class="rk-input" style="max-width:300px;padding:6px 10px;">
            <button type="submit" name="action" value="approved" class="rk-btn rk-btn-sm">Setujui</button>
            <button type="submit" name="action" value="rejected" class="rk-btn rk-btn-danger rk-btn-sm">Tolak</button>
        </form>
    </div>
    @empty
    <p class="rk-muted" style="margin:0;">Tidak ada produk pending.</p>
    @endforelse
</div>

<div class="rk-card" style="margin-bottom:18px;">
    <h3 style="margin-top:0;">Moderasi Semua Produk ({{ $allProducts->count() }})</h3>
    <div class="rk-table-wrap">
        <table class="rk-table">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Penjual</th>
                    <th>Status</th>
                    <th>Hapus dgn Alasan</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($allProducts as $p)
                <tr>
                    <td><a href="{{ route('products.show', $p->id) }}">{{ $p->name }}</a></td>
                    <td>{{ $p->seller->username ?? '-' }}</td>
                    <td><span class="rk-status {{ $p->status }}">{{ $p->status }}</span></td>
                    <td>
                        <form action="{{ route('admin.products.destroy', $p->id) }}" method="POST" style="display:flex;gap:6px;" onsubmit="return confirm('Hapus produk ini?')">
                            @csrf @method('DELETE')
                            <input type="text" name="reason" placeholder="Alasan penghapusan" class="rk-input" style="padding:4px 8px;font-size:13px;" required>
                            <button type="submit" class="rk-btn rk-btn-danger rk-btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="rk-card">
    <h3 style="margin-top:0;">Kelola Pengguna ({{ $users->count() }})</h3>
    <div class="rk-table-wrap">
        <table class="rk-table">
            <thead>
                <tr>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Poin Eco</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $u)
                <tr>
                    <td>{{ $u->username }}</td>
                    <td>{{ $u->email }}</td>
                    <td><span class="rk-pill {{ $u->isAdmin() ? 'admin' : '' }}">{{ $u->role }}</span></td>
                    <td>{{ $u->eco_points }}</td>
                    <td style="display:flex;gap:6px;">
                        @if ($u->id !== auth()->id())
                        <form action="{{ route('admin.users.role', $u->id) }}" method="POST">@csrf @method('PATCH')<button type="submit" class="rk-btn rk-btn-outline rk-btn-sm">{{ $u->isAdmin() ? 'Jadikan User' : 'Jadikan Admin' }}</button></form>
                        <form action="{{ route('admin.users.destroy', $u->id) }}" method="POST" onsubmit="return confirm('Hapus akun ini?')">@csrf @method('DELETE')<button type="submit" class="rk-btn rk-btn-danger rk-btn-sm">Hapus</button></form>
                        @else
                        <span class="rk-muted">(Kamu)</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
@endsection