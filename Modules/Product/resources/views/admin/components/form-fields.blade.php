<!-- Nama Barang -->
<div class="mb-3">
    <label for="nama" class="form-label">
        Nama Barang <span class="text-danger">*</span>
    </label>
    <input type="text" name="nama" id="nama" value="{{ old('nama', $product->nama ?? '') }}" 
        class="form-control @error('nama') is-invalid @enderror" required autofocus>
    @error('nama')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<!-- Kategori -->
<div class="mb-3">
    <label for="kategori" class="form-label">Kategori</label>
    <input type="text" name="kategori" id="kategori" value="{{ old('kategori', $product->kategori ?? '') }}" 
        class="form-control @error('kategori') is-invalid @enderror" placeholder="Contoh: Elektronik, Makanan, dll">
    @error('kategori')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<!-- Harga -->
<div class="mb-3">
    <label for="harga" class="form-label">
        Harga (Rp) <span class="text-danger">*</span>
    </label>
    <div class="input-group">
        <span class="input-group-text">Rp</span>
        <input type="number" name="harga" id="harga" value="{{ old('harga', $product->harga ?? '') }}" 
            class="form-control @error('harga') is-invalid @enderror" step="0.01" min="0" required placeholder="0">
        @error('harga')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<!-- Stok -->
<div class="mb-3">
    <label for="stok" class="form-label">
        Stok <span class="text-danger">*</span>
    </label>
    <input type="number" name="stok" id="stok" value="{{ old('stok', $product->stok ?? 0) }}" 
        class="form-control @error('stok') is-invalid @enderror" min="0" required placeholder="0">
    @error('stok')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<!-- Deskripsi -->
<div class="mb-3">
    <label for="deskripsi" class="form-label">Deskripsi</label>
    <textarea name="deskripsi" id="deskripsi" rows="4" 
        class="form-control @error('deskripsi') is-invalid @enderror" 
        placeholder="Deskripsi detail barang...">{{ old('deskripsi', $product->deskripsi ?? '') }}</textarea>
    @error('deskripsi')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
