<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class OrderController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $orders = collect();

        if (Schema::hasTable('transactions')) {
            $query = DB::table('transactions');

            if (Schema::hasColumn('transactions', 'user_id')) {
                $query->where('user_id', $user->id);
            } elseif (Schema::hasColumn('transactions', 'buyer_id')) {
                $query->where('buyer_id', $user->id);
            } elseif (Schema::hasColumn('transactions', 'customer_id')) {
                $query->where('customer_id', $user->id);
            } else {
                // Jika nama kolomnya berbeda, kembalikan kosong dulu agar tidak error
                return view('orders.index', compact('orders'));
            }

            if (Schema::hasColumn('transactions', 'created_at')) {
                $query->orderByDesc('created_at');
            }

            $orders = $query->get();
        }

        return view('orders.index', compact('orders'));
    }
}