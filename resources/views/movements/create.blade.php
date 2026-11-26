@extends('layouts.app')

@section('title', 'Catat Pergerakan Stok')

@section('content')
    <div class="form-card">
        <h1 class="h4 mb-4">Catat pergerakan stok</h1>

        <form action="{{ route('movements.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Barang</label>
                <select name="product_id" class="form-select @error('product_id') is-invalid @enderror">
                    <option value="">Pilih barang</option>
                    @foreach ($products as $p)
                        <option value="{{ $p->id }}" {{ old('product_id') == $p->id ? 'selected' : '' }}>
                            {{ $p->nama }} ({{ $p->kode }}) - stok {{ $p->stok }}
                        </option>
                    @endforeach
                </select>
                @error('product_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tipe</label>
                    <select name="tipe" class="form-select @error('tipe') is-invalid @enderror">
                        <option value="masuk" {{ old('tipe') == 'masuk' ? 'selected' : '' }}>Barang masuk</option>
                        <option value="keluar" {{ old('tipe') == 'keluar' ? 'selected' : '' }}>Barang keluar</option>
                    </select>
                    @error('tipe') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Jumlah</label>
                    <input type="number" name="jumlah" min="1" value="{{ old('jumlah') }}"
                           class="form-control @error('jumlah') is-invalid @enderror">
                    @error('jumlah') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Keterangan (opsional)</label>
                <input type="text" name="keterangan" value="{{ old('keterangan') }}"
                       class="form-control @error('keterangan') is-invalid @enderror"
                       placeholder="Contoh: restock dari supplier">
                @error('keterangan') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="d-flex gap-2 mt-2">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('movements.index') }}" class="btn btn-light">Batal</a>
            </div>
        </form>
    </div>
@endsection