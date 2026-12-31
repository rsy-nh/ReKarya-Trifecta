<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class StoreController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $products = collect();

        if (Schema::hasTable('products')) {
            $products = DB::table('products')
                ->where('user_id', $user->id)
                ->orderByDesc('created_at')
                ->get();
        }

        return view('store.index', compact('user', 'products'));
    }
}