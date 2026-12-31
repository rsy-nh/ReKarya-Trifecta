<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ShopController extends Controller
{
    public function home(Request $request)
    {
        $kategoriAktif = array_key_exists((string) $request->query('kategori'), Product::CATEGORIES) ? $request->query('kategori') : null;
        $limbahAktif = in_array($request->query('limbah'), Product::WASTE_TYPES, true) ? $request->query('limbah') : null;
        $searchQuery = trim((string) $request->query('q', ''));

        $products = Product::with('seller:id,username,name,profile_picture')
            ->whereHas('seller')
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->where('status', 'approved')
            ->when($kategoriAktif, fn($q) => $q->where('category', $kategoriAktif))
            ->when($limbahAktif, fn($q) => $q->where('waste_type', $limbahAktif))
            ->when($searchQuery !== '', fn($q) => $q->where(
                fn($sub) =>
                $sub->where('name', 'like', "%{$searchQuery}%")
                    ->orWhere('description', 'like', "%{$searchQuery}%")
                    ->orWhere('waste_type', 'like', "%{$searchQuery}%")
            ))
            ->latest()->get();

        return view('home', compact('products', 'kategoriAktif', 'limbahAktif', 'searchQuery'));
    }

    public function show(int $id)
    {
        $product = Product::with(['seller:id,username,name,profile_picture', 'reviews.user'])
            ->withAvg('reviews', 'rating')->withCount('reviews')->findOrFail($id);

        $canPreview = Auth::check() && (Auth::id() === $product->user_id || Auth::user()->isAdmin());
        if (!$canPreview && ($product->status !== 'approved' || !$product->seller)) abort(404);

        $relatedProducts = Product::with('seller:id,username,name,profile_picture')->whereHas('seller')
            ->where('status', 'approved')->where('id', '!=', $product->id)->latest()->limit(3)->get();

        return view('product', compact('product', 'relatedProducts'));
    }

    public function cart()
    {
        $items = DB::table('carts')
            ->join('products', 'carts.product_id', '=', 'products.id')
            ->join('users', 'products.user_id', '=', 'users.id')
            ->where('carts.user_id', Auth::id())
            ->whereNull('products.deleted_at')->whereNull('users.deleted_at')
            ->where('products.status', 'approved')
            ->select(
                'carts.id as cart_id',
                'carts.quantity',
                'carts.packaging_option',
                'products.id as product_id',
                'products.name',
                'products.category',
                'products.price',
                'products.stock',
                'products.discount_percent',
                'products.discount_min_qty',
                'products.image',
                'users.username as seller_username'
            )->get();

        $subtotal = 0;
        $discount = 0;
        foreach ($items as $item) {
            $tmpProduct = new Product((array) $item);
            $item->item_subtotal = (float) $item->price * $item->quantity;
            $item->item_discount = $tmpProduct->calculateDiscount((int) $item->quantity);
            $subtotal += $item->item_subtotal;
            $discount += $item->item_discount;
        }

        return view('cart-orders', [
            'tab' => 'cart',
            'cartItems' => $items,
            'cartSubtotal' => $subtotal,
            'cartDiscount' => $discount,
            'orders' => collect(),
            'user' => Auth::user(),
        ]);
    }

    public function addToCart(Request $request, Product $product)
    {
        $data = $request->validate([
            'qty' => ['nullable', 'integer', 'min:1', 'max:999'],
            'packaging' => ['nullable', 'in:wadah_sendiri,kardus_daur_ulang'],
            'action_type' => ['nullable', 'in:cart,buy'],
        ]);

        if ($product->status !== 'approved' || !$product->seller) return back()->with('error', 'Produk belum tersedia.');
        if ($product->user_id === Auth::id()) return back()->with('error', 'Tidak dapat membeli produk sendiri.');
        if ($product->stock < 1) return back()->with('error', "Stok \"{$product->name}\" habis.");

        $qty = $data['qty'] ?? 1;
        $packaging = $data['packaging'] ?? Auth::user()->setting('opsi_kemasan', 'wadah_sendiri');
        $existing = DB::table('carts')->where('user_id', Auth::id())->where('product_id', $product->id)->first();
        $newQty = min($product->stock, ($existing ? $existing->quantity : 0) + $qty);

        if ($existing) {
            DB::table('carts')->where('id', $existing->id)->update(['quantity' => $newQty, 'packaging_option' => $packaging, 'updated_at' => now()]);
        } else {
            DB::table('carts')->insert([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
                'quantity' => $newQty,
                'packaging_option' => $packaging,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return ($data['action_type'] ?? 'cart') === 'buy'
            ? redirect()->route('cart.index')->with('success', 'Silakan cek ringkasan dan lanjutkan checkout.')
            : back()->with('success', "\"{$product->name}\" ditambahkan ke keranjang.");
    }

    public function updateCart(Request $request, int $cartId)
    {
        $data = $request->validate(['quantity' => ['required', 'integer', 'min:1', 'max:999']]);
        $row = DB::table('carts')->where('id', $cartId)->where('user_id', Auth::id())->first();
        if (!$row) return back()->with('error', 'Item tidak ditemukan.');

        $product = Product::find($row->product_id);
        if (!$product || $product->stock < 1) {
            DB::table('carts')->where('id', $cartId)->delete();
            return back()->with('error', 'Produk sudah tidak tersedia.');
        }

        DB::table('carts')->where('id', $cartId)->update(['quantity' => min($data['quantity'], $product->stock), 'updated_at' => now()]);
        return back()->with('success', 'Jumlah keranjang diperbarui.');
    }

    public function removeCart(int $cartId)
    {
        DB::table('carts')->where('id', $cartId)->where('user_id', Auth::id())->delete();
        return back()->with('success', 'Item dihapus dari keranjang.');
    }

    public function checkout(Request $request)
    {
        $data = $request->validate([
            'packaging_option' => ['required', 'in:wadah_sendiri,kardus_daur_ulang'],
            'payment_method' => ['required', 'in:tunai,qris,transfer'],
            'use_points' => ['nullable', 'integer', 'min:0'],
        ]);

        try {
            $invoice = DB::transaction(function () use ($data) {
                $user = User::whereKey(Auth::id())->lockForUpdate()->firstOrFail();
                $cartRows = DB::table('carts')->where('user_id', $user->id)->get();
                if ($cartRows->isEmpty()) throw new \RuntimeException('Keranjang masih kosong.');

                $subtotal = 0;
                $itemDiscountTotal = 0;
                $prepared = [];
                $sellerIds = [];
                foreach ($cartRows as $row) {
                    $product = Product::whereKey($row->product_id)->lockForUpdate()->first();
                    if (!$product || $product->status !== 'approved' || $product->stock < $row->quantity) {
                        throw new \RuntimeException('Stok produk berubah atau tidak mencukupi.');
                    }
                    $line = (float) $product->price * $row->quantity;
                    $lineDisc = $product->calculateDiscount((int) $row->quantity);
                    $subtotal += $line;
                    $itemDiscountTotal += $lineDisc;
                    $sellerIds[$product->user_id] = true;
                    $prepared[] = compact('product', 'row', 'line', 'lineDisc');
                }

                // Total Bayar = (Subtotal - Diskon) + Kemasan - Potongan Poin Eco
                $pack = Transaction::PACKAGING_OPTIONS[$data['packaging_option']];
                $beforePoints = max(0, $subtotal - $itemDiscountTotal + $pack['fee']);
                $pointsUsed = min((int) ($data['use_points'] ?? 0), min($user->eco_points, (int) floor($beforePoints / 100)));
                $totalDiscount = $itemDiscountTotal + ($pointsUsed * 100);
                $totalAmount = max(0, $beforePoints - ($pointsUsed * 100));
                $invoiceCode = 'RK-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));

                $tx = Transaction::create([
                    'invoice_code' => $invoiceCode,
                    'buyer_id' => $user->id,
                    'subtotal' => $subtotal,
                    'discount_amount' => $totalDiscount,
                    'packaging_option' => $data['packaging_option'],
                    'packaging_fee' => $pack['fee'],
                    'eco_points_used' => $pointsUsed,
                    'eco_points_earned' => $pack['points'],
                    'total_amount' => $totalAmount,
                    'payment_method' => $data['payment_method'],
                    'status' => 'diproses',
                ]);

                foreach ($prepared as $p) {
                    TransactionItem::create([
                        'transaction_id' => $tx->id,
                        'product_id' => $p['product']->id,
                        'seller_id' => $p['product']->user_id,
                        'product_name_snapshot' => $p['product']->name,
                        'price_snapshot' => $p['product']->price,
                        'quantity' => $p['row']->quantity,
                        'item_subtotal' => $p['line'],
                        'item_discount' => $p['lineDisc'],
                        'fulfillment_status' => 'menunggu',
                    ]);
                    $p['product']->decrement('stock', $p['row']->quantity);
                    $p['product']->increment('sold_count', $p['row']->quantity);
                }

                $user->update(['eco_points' => $user->eco_points - $pointsUsed + $pack['points']]);
                DB::table('carts')->where('user_id', $user->id)->delete();

                $notifs = [[
                    'user_id' => $user->id,
                    'title' => 'Pesanan Berhasil Dibuat',
                    'type' => 'order',
                    'reason' => null,
                    'is_read' => false,
                    'message' => "Pesanan {$invoiceCode} diproses. Total Rp " . number_format($totalAmount, 0, ',', '.') . ($pack['points'] > 0 ? " (+{$pack['points']} Poin Eco)." : '.'),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]];
                foreach (array_keys($sellerIds) as $sellerId) {
                    $notifs[] = [
                        'user_id' => $sellerId,
                        'title' => 'Pesanan Baru Masuk',
                        'type' => 'sale',
                        'reason' => null,
                        'is_read' => false,
                        'message' => "Ada pesanan baru ({$invoiceCode}) untuk produk di Toko Saya.",
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
                DB::table('notifications')->insert($notifs);
                return $invoiceCode;
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('orders.index')->with('success', "Checkout berhasil! Invoice: {$invoice}");
    }

    public function orders()
    {
        $orders = Transaction::with('items')->where('buyer_id', Auth::id())->orderByDesc('created_at')->get();
        return view('cart-orders', [
            'tab' => 'orders',
            'cartItems' => collect(),
            'cartSubtotal' => 0,
            'cartDiscount' => 0,
            'orders' => $orders,
            'user' => Auth::user(),
        ]);
    }
}
