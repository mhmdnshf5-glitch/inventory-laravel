<?php

namespace App\Http\Controllers;

use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $products = Product::all();

        return view('dashboard', [
            'totalJenis' => $products->count(),
            'totalStok'  => $products->sum('stok'),
            'nilaiStok'  => $products->sum(fn ($p) => $p->harga * $p->stok),
            'menipis'    => $products->where('stok', '<=', 5)->sortBy('stok')->values(),
            'terbaru'    => Product::latest()->take(5)->get(),
        ]);
    }
}