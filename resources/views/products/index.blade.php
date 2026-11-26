@extends('layouts.app')

@section('title', 'Data Barang')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Data Barang</h1>
        <a href="{{ route('products.create') }}" class="btn btn-primary">Tambah barang</a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="stat">
                <div class="stat-num">{{ $products->count() }}</div>
                <div class="text-muted">Jenis barang</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat">
                <div class="stat-num">{{ number_format($products->sum('stok'), 0, ',', '.') }}</div>
                <div class="text-muted">Total stok</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat stat-warn">
                <div class="stat-num">{{ $products->where('stok', '<=', 5)->count() }}</div>
                <div class="text-muted">Stok menipis (5 atau kurang)</div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Kode</th>
                        <th>Nama</th>
                        <th class="text-end">Harga</th>
                        <th class="text-center">Stok</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $p)
                        <tr>
                            <td class="ps-4">{{ $p->kode }}</td>
                            <td>{{ $p->nama }}</td>
                            <td class="text-end">Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                            <td class="text-center">
                                @if ($p->stok <= 5)
                                    <span class="badge text-bg-warning">{{ $p->stok }} · Menipis</span>
                                @else
                                    <span class="badge text-bg-light border">{{ $p->stok }}</span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                <a href="{{ route('products.edit', $p->id) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                <form action="{{ route('products.destroy', $p->id) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin hapus barang ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-5">
                                Belum ada barang. Klik "Tambah barang" untuk mulai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection