@csrf

<div class="mb-3">
    <label class="form-label">Kode barang</label>
    <input type="text" name="kode" class="form-control @error('kode') is-invalid @enderror"
           value="{{ old('kode', $product->kode ?? '') }}">
    @error('kode') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Nama barang</label>
    <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
           value="{{ old('nama', $product->nama ?? '') }}">
    @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Harga (Rp)</label>
        <input type="number" name="harga" class="form-control @error('harga') is-invalid @enderror"
               value="{{ old('harga', $product->harga ?? '') }}">
        @error('harga') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Stok</label>
        <input type="number" name="stok" class="form-control @error('stok') is-invalid @enderror"
               value="{{ old('stok', $product->stok ?? 0) }}">
        @error('stok') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="d-flex gap-2 mt-2">
    <button type="submit" class="btn btn-primary">
        {{ isset($product) ? 'Simpan perubahan' : 'Simpan barang' }}
    </button>
    <a href="{{ route('products.index') }}" class="btn btn-light">Batal</a>
</div>