<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class MovementController extends Controller
{
    public function index()
    {
        $movements = StockMovement::with('product')->latest()->take(50)->get();

        return view('movements.index', compact('movements'));
    }

    public function create()
    {
        $products = Product::orderBy('nama')->get();

        return view('movements.create', compact('products'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'tipe'       => 'required|in:masuk,keluar',
            'jumlah'     => 'required|integer|min:1',
            'keterangan' => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($data) {
            $product = Product::lockForUpdate()->findOrFail($data['product_id']);

            if ($data['tipe'] === 'keluar' && $data['jumlah'] > $product->stok) {
                throw ValidationException::withMessages([
                    'jumlah' => 'Stok tidak cukup. Stok saat ini: ' . $product->stok,
                ]);
            }

            $product->stok += $data['tipe'] === 'masuk' ? $data['jumlah'] : -$data['jumlah'];
            $product->save();

            StockMovement::create($data);
        });

        return redirect()->route('movements.index')->with('success', 'Pergerakan stok berhasil dicatat!');
    }
}