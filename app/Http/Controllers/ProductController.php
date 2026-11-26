<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode'  => 'required|unique:products,kode',
            'nama'  => 'required',
            'harga' => 'required|numeric|min:0',
            'stok'  => 'required|integer|min:0',
        ]);

        $product = Product::create($data);

        if ($product->stok > 0) {
            StockMovement::create([
                'product_id' => $product->id,
                'tipe'       => 'masuk',
                'jumlah'     => $product->stok,
                'keterangan' => 'Stok awal',
            ]);
        }

        return redirect()->route('products.index')->with('success', 'Barang berhasil ditambah!');
    }

    public function show(Product $product) {}

    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'kode'  => 'required|unique:products,kode,' . $product->id,
            'nama'  => 'required',
            'harga' => 'required|numeric|min:0',
            'stok'  => 'required|integer|min:0',
        ]);

        $stokLama = (int) $product->stok;

        $product->update($data);

        $selisih = (int) $data['stok'] - $stokLama;

        if ($selisih !== 0) {
            StockMovement::create([
                'product_id' => $product->id,
                'tipe'       => $selisih > 0 ? 'masuk' : 'keluar',
                'jumlah'     => abs($selisih),
                'keterangan' => 'Penyesuaian stok dari halaman Produk',
            ]);
        }

        return redirect()->route('products.index')->with('success', 'Barang berhasil diubah!');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Barang berhasil dihapus!');
    }
}