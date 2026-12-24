<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request): View
    {
        $validCategories = ['bahan_olahan', 'kreasi_jadi'];
        $validWasteTypes = [
            'Plastik',
            'Kertas & Karton',
            'Kain Perca',
            'Kaca & Logam',
            'Kayu & Organik',
        ];

        $kategoriAktif = in_array($request->query('kategori'), $validCategories, true)
            ? $request->query('kategori')
            : null;

        $limbahAktif = in_array($request->query('limbah'), $validWasteTypes, true)
            ? $request->query('limbah')
            : null;

        $products = Product::with(['seller:id,username', 'primaryImage'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->where('status', 'approved')
            ->when($kategoriAktif, fn($query) => $query->where('category', $kategoriAktif))
            ->when($limbahAktif, fn($query) => $query->where('waste_type', $limbahAktif))
            ->latest()
            ->get();

        return view('home.index', compact(
            'products',
            'validWasteTypes',
            'kategoriAktif',
            'limbahAktif'
        ));
    }
}
