<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ManageController extends Controller
{
    private function ensureAdmin(): void
    {
        abort_unless(Auth::user()?->isAdmin(), 403, 'Halaman khusus Admin.');
    }

    private function notify(int $userId, string $title, string $message, string $type, ?string $reason = null): void
    {
        DB::table('notifications')->insert([
            'user_id' => $userId,
            'title' => $title,
            'message' => $message,
            'type' => $type,
            'reason' => $reason,
            'is_read' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function store(Request $request)
    {
        $products = Product::where('user_id', Auth::id())->latest()->get();
        $editing = $request->query('edit') ? $products->firstWhere('id', (int) $request->query('edit')) : null;
        $incomingOrders = TransactionItem::with('transaction.buyer:id,username,name')
            ->where('seller_id', Auth::id())->orderByDesc('created_at')->get();

        return view('manage', [
            'tab' => 'store',
            'products' => $products,
            'editing' => $editing,
            'incomingOrders' => $incomingOrders,
            'pendingProducts' => collect(),
            'allProducts' => collect(),
            'users' => collect(),
        ]);
    }

    public function saveProduct(Request $request)
    {
        $data = $this->validateProduct($request);
        [$mainImage, $gallery] = $this->uploadImages($request);

        Product::create(array_merge($data, [
            'user_id' => Auth::id(),
            'image' => $mainImage,
            'gallery' => !empty($gallery) ? $gallery : null,
            'status' => 'pending',
        ]));
        return redirect()->route('store.index')->with('success', 'Produk dikirim dan menunggu verifikasi Admin.');
    }

    public function updateProduct(Request $request, Product $product)
    {
        abort_unless($product->user_id === Auth::id(), 403);
        $data = $this->validateProduct($request);
        [$mainImage, $gallery] = $this->uploadImages($request);

        $product->update(array_merge($data, [
            'image' => $mainImage ?? $product->image,
            'gallery' => !empty($gallery) ? $gallery : $product->gallery,
            'status' => 'pending',
            'admin_note' => null,
        ]));
        return redirect()->route('store.index')->with('success', 'Produk diperbarui & menunggu verifikasi ulang.');
    }

    public function deleteProduct(Product $product)
    {
        abort_unless($product->user_id === Auth::id(), 403);
        $product->update(['status' => 'deleted']);
        DB::table('carts')->where('product_id', $product->id)->delete();
        $product->delete();
        return back()->with('success', 'Produk berhasil dihapus.');
    }

    public function updateOrderItemStatus(Request $request, TransactionItem $item)
    {
        abort_unless($item->seller_id === Auth::id(), 403);
        $data = $request->validate(['fulfillment_status' => ['required', 'in:menunggu,diproses,dikirim,selesai,dibatalkan']]);
        $item->update(['fulfillment_status' => $data['fulfillment_status']]);

        $tx = Transaction::with('items')->find($item->transaction_id);
        if ($tx) {
            $statuses = $tx->items->pluck('fulfillment_status')->unique();
            if ($statuses->count() === 1) {
                $tx->update(['status' => match ($statuses->first()) {
                    'selesai' => 'selesai',
                    'dikirim' => 'dikirim',
                    'dibatalkan' => 'dibatalkan',
                    default => 'diproses',
                }]);
            }
            if ($tx->buyer_id) {
                $this->notify(
                    $tx->buyer_id,
                    'Status Pesanan Diperbarui',
                    "\"{$item->product_name_snapshot}\" ({$tx->invoice_code}) berstatus: {$data['fulfillment_status']}.",
                    'order'
                );
            }
        }
        return back()->with('success', 'Status pesanan diperbarui.');
    }

    public function admin()
    {
        $this->ensureAdmin();
        return view('manage', [
            'tab' => 'admin',
            'products' => collect(),
            'editing' => null,
            'incomingOrders' => collect(),
            'pendingProducts' => Product::with('seller:id,username,name')->where('status', 'pending')->latest()->get(),
            'allProducts' => Product::with('seller:id,username,name')->latest()->get(),
            'users' => User::orderByDesc('created_at')->get(),
        ]);
    }

    public function verifyProduct(Request $request, Product $product)
    {
        $this->ensureAdmin();
        $data = $request->validate([
            'action' => ['required', 'in:approved,rejected'],
            'reason' => ['nullable', 'required_if:action,rejected', 'string', 'max:500'],
        ], ['reason.required_if' => 'Alasan wajib diisi saat menolak produk.']);

        $product->update(['status' => $data['action'], 'admin_note' => $data['reason'] ?? null]);
        $approved = $data['action'] === 'approved';
        $this->notify(
            $product->user_id,
            $approved ? 'Produk Disetujui!' : 'Produk Ditolak',
            $approved ? "Produk \"{$product->name}\" telah tayang." : "Produk \"{$product->name}\" ditolak Admin.",
            'moderation',
            $data['reason'] ?? null
        );
        return back()->with('success', 'Status produk diperbarui.');
    }

    public function adminDeleteProduct(Request $request, Product $product)
    {
        $this->ensureAdmin();
        $data = $request->validate(['reason' => ['required', 'string', 'max:500']], ['reason.required' => 'Alasan wajib diisi.']);
        $product->update(['status' => 'deleted', 'admin_note' => $data['reason']]);
        DB::table('carts')->where('product_id', $product->id)->delete();
        $product->delete();
        $this->notify(
            $product->user_id,
            'Produk Dihapus Admin',
            "Produk \"{$product->name}\" dihapus karena melanggar ketentuan.",
            'moderation',
            $data['reason']
        );
        return back()->with('success', 'Produk dihapus & alasan dikirim ke penjual.');
    }

    public function toggleRole(User $user)
    {
        $this->ensureAdmin();
        if ($user->id === Auth::id()) return back()->with('error', 'Tidak bisa mengubah role sendiri.');
        $role = $user->isAdmin() ? 'user' : 'admin';
        $user->update(['role' => $role]);
        return back()->with('success', "Role {$user->username} diubah menjadi {$role}.");
    }

    public function deleteUser(User $user)
    {
        $this->ensureAdmin();
        if ($user->id === Auth::id()) return back()->with('error', 'Tidak bisa menghapus akun sendiri.');
        $ids = Product::where('user_id', $user->id)->pluck('id');
        if ($ids->isNotEmpty()) {
            DB::table('carts')->whereIn('product_id', $ids)->delete();
            Product::whereIn('id', $ids)->update(['status' => 'deleted']);
            Product::whereIn('id', $ids)->delete();
        }
        $user->delete();
        return back()->with('success', "Akun {$user->username} berhasil dihapus.");
    }

    private function validateProduct(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'category' => ['required', Rule::in(array_keys(Product::CATEGORIES))],
            'waste_type' => ['required', Rule::in(Product::WASTE_TYPES)],
            'price' => ['required', 'numeric', 'min:1000'],
            'discount_percent' => ['nullable', 'integer', 'min:0', 'max:90'],
            'discount_min_qty' => ['nullable', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'description' => ['required', 'string', 'min:10', 'max:2000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'gallery' => ['nullable', 'array', 'max:4'],
            'gallery.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        // Otomatis pakai aturan diskon kategori jika dikosongkan
        $def = Product::DEFAULT_DISCOUNTS[$data['category']];
        $data['discount_percent'] = ($data['discount_percent'] ?? 0) > 0 ? $data['discount_percent'] : $def['percent'];
        $data['discount_min_qty'] = ($data['discount_min_qty'] ?? 0) > 0 ? $data['discount_min_qty'] : $def['min_qty'];
        return $data;
    }

    private function uploadImages(Request $request): array
    {
        $mainImage = null;
        $gallery = [];
        if ($request->hasFile('image') || $request->hasFile('gallery')) {
            $dir = public_path('uploads/products');
            File::ensureDirectoryExists($dir);
            if ($request->hasFile('image')) {
                $f = $request->file('image');
                $name = 'prod_' . time() . '_' . Str::random(8) . '.' . $f->extension();
                $f->move($dir, $name);
                $mainImage = 'uploads/products/' . $name;
            }
            foreach ($request->file('gallery', []) as $f) {
                $name = 'gal_' . time() . '_' . Str::random(8) . '.' . $f->extension();
                $f->move($dir, $name);
                $gallery[] = 'uploads/products/' . $name;
            }
        }
        return [$mainImage, $gallery];
    }
}
