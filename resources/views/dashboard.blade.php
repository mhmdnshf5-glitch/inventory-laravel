@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h1 class="h3 mb-4">Dashboard</h1>

    <div class="row g-3 mb-4">
        <div class="col-lg-3 col-md-6">
            <div class="stat">
                <div class="stat-num">{{ $totalJenis }}</div>
                <div class="text-muted">Jenis barang</div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="stat">
                <div class="stat-num">{{ number_format($totalStok, 0, ',', '.') }}</div>
                <div class="text-muted">Total stok</div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="stat stat-warn">
                <div class="stat-num">{{ $menipis->count() }}</div>
                <div class="text-muted">Stok menipis</div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="stat">
                <div class="stat-num" style="font-size: 1.4rem">Rp {{ number_format($nilaiStok, 0, ',', '.') }}</div>
                <div class="text-muted">Nilai total stok</div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-3 fw-bold">Stok menipis</div>
                <ul class="list-group list-group-flush">
                    @forelse ($menipis as $p)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span>{{ $p->nama }} <small class="text-muted">{{ $p->kode }}</small></span>
                            <span class="badge text-bg-warning">{{ $p->stok }}</span>
                        </li>
                    @empty
                        <li class="list-group-item text-center text-muted py-4">Semua stok aman.</li>
                    @endforelse
                </ul>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-3 fw-bold">Barang terbaru</div>
                <ul class="list-group list-group-flush">
                    @forelse ($terbaru as $p)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span>{{ $p->nama }} <small class="text-muted">{{ $p->kode }}</small></span>
                            <span class="text-muted">Rp {{ number_format($p->harga, 0, ',', '.') }}</span>
                        </li>
                    @empty
                        <li class="list-group-item text-center text-muted py-4">Belum ada barang.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
@endsection