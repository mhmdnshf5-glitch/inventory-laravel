<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'dari'   => 'nullable|date',
            'sampai' => 'nullable|date|after_or_equal:dari',
        ]);

        $dari   = $request->input('dari') ?: now()->startOfMonth()->toDateString();
        $sampai = $request->input('sampai') ?: now()->toDateString();

        // Bagian 1: stok semua barang saat ini
        $products  = Product::orderBy('nama')->get();
        $totalStok = $products->sum('stok');
        $nilaiStok = $products->sum(fn ($p) => $p->harga * $p->stok);

        // Bagian 2: pergerakan stok pada periode yang dipilih
        $movements = StockMovement::with('product')
            ->whereDate('created_at', '>=', $dari)
            ->whereDate('created_at', '<=', $sampai)
            ->get();

        $totalMasuk  = $movements->where('tipe', 'masuk')->sum('jumlah');
        $totalKeluar = $movements->where('tipe', 'keluar')->sum('jumlah');

        $perBarang = $movements->groupBy('product_id')->map(function ($rows) {
            return [
                'produk' => $rows->first()->product,
                'masuk'  => $rows->where('tipe', 'masuk')->sum('jumlah'),
                'keluar' => $rows->where('tipe', 'keluar')->sum('jumlah'),
            ];
        });

        return view('reports.index', compact(
            'dari', 'sampai', 'products', 'totalStok', 'nilaiStok',
            'totalMasuk', 'totalKeluar', 'perBarang'
        ));
    }
}