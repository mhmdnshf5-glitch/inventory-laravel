@extends('layouts.app')

@section('title', 'Laporan')

@section('content')
    <style>
        @media print {
            .app-nav { display: none !important; }
            body { background: #fff; }
        }
    </style>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Laporan</h1>
        <button onclick="window.print()" class="btn btn-outline-secondary d-print-none">Cetak laporan</button>
    </div>

    <form method="GET" action="{{ route('reports.index') }}" class="card border-0 shadow-sm p-3 mb-4 d-print-none">
        <div class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Dari tanggal</label>
                <input type="date" name="dari" value="{{ $dari }}" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label">Sampai tanggal</label>
                <input type="date" name="sampai" value="{{ $sampai }}"
                       class="form-control @error('sampai') is-invalid @enderror">
                @error('sampai') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary w-100">Tampilkan</button>
            </div>
        </div>
    </form>

    {{-- Bagian 1: stok barang --}}
    <h2 class="h5 mb-1">Laporan stok barang</h2>
    <p class="text-muted">Kondisi stok per {{ now()->format('d M Y') }}</p>

    <div class="card border-0 shadow-sm mb-5">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Kode</th>
                        <th>Nama</th>
                        <th class="text-end">Harga</th>
                        <th class="text-center">Stok</th>
                        <th class="text-end pe-4">Nilai stok</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $p)
                        <tr>
                            <td class="ps-4">{{ $p->kode }}</td>
                            <td>{{ $p->nama }}</td>
                            <td class="text-end">Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                            <td class="text-center">{{ $p->stok }}</td>
                            <td class="text-end pe-4">Rp {{ number_format($p->harga * $p->stok, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Belum ada barang.</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="fw-bold">
                        <td colspan="3" class="ps-4">Total</td>
                        <td class="text-center">{{ number_format($totalStok, 0, ',', '.') }}</td>
                        <td class="text-end pe-4">Rp {{ number_format($nilaiStok, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    {{-- Bagian 2: rekap pergerakan --}}
    <h2 class="h5 mb-1">Rekap pergerakan stok</h2>
    <p class="text-muted">
        Periode {{ \Carbon\Carbon::parse($dari)->format('d M Y') }}
        sampai {{ \Carbon\Carbon::parse($sampai)->format('d M Y') }}
    </p>

    <div class="row g-3 mb-3">
        <div class="col-md-6">
            <div class="stat">
                <div class="stat-num">{{ number_format($totalMasuk, 0, ',', '.') }}</div>
                <div class="text-muted">Total barang masuk</div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="stat stat-warn">
                <div class="stat-num">{{ number_format($totalKeluar, 0, ',', '.') }}</div>
                <div class="text-muted">Total barang keluar</div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Barang</th>
                        <th class="text-center">Masuk</th>
                        <th class="text-center pe-4">Keluar</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($perBarang as $row)
                        <tr>
                            <td class="ps-4">
                                {{ $row['produk']->nama }}
                                <small class="text-muted">{{ $row['produk']->kode }}</small>
                            </td>
                            <td class="text-center">{{ $row['masuk'] }}</td>
                            <td class="text-center pe-4">{{ $row['keluar'] }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted py-4">
                                Tidak ada pergerakan stok pada periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection