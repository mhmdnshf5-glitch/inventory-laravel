@extends('layouts.app')

@section('title', 'Pergerakan Stok')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Pergerakan Stok</h1>
        <a href="{{ route('movements.create') }}" class="btn btn-primary">Catat pergerakan</a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Tanggal</th>
                        <th>Barang</th>
                        <th>Tipe</th>
                        <th class="text-end">Jumlah</th>
                        <th class="pe-4">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($movements as $m)
                        <tr>
                            <td class="ps-4">{{ $m->created_at->format('d M Y, H:i') }}</td>
                            <td>{{ $m->product->nama }} <small class="text-muted">{{ $m->product->kode }}</small></td>
                            <td>
                                @if ($m->tipe === 'masuk')
                                    <span class="badge text-bg-success">Masuk</span>
                                @else
                                    <span class="badge text-bg-danger">Keluar</span>
                                @endif
                            </td>
                            <td class="text-end">{{ $m->tipe === 'masuk' ? '+' : '-' }}{{ $m->jumlah }}</td>
                            <td class="pe-4 text-muted">{{ $m->keterangan ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-5">
                                Belum ada pergerakan stok. Klik "Catat pergerakan" untuk mulai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection