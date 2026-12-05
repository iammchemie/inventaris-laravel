@php($item = $item ?? null)

<div class="row g-3">
    <div class="col-md-4">
        <label for="code" class="form-label">Kode Barang <span class="text-danger">*</span></label>
        <input type="text" class="form-control @error('code') is-invalid @enderror" id="code" name="code"
            value="{{ old('code', $item->code ?? '') }}" placeholder="Contoh: BRG-001" required>
        @error('code')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-8">
        <label for="name" class="form-label">Nama Barang <span class="text-danger">*</span></label>
        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
            value="{{ old('name', $item->name ?? '') }}" placeholder="Contoh: Kertas HVS A4" required>
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-6">
        <label for="category_id" class="form-label">Kategori <span class="text-danger">*</span></label>
        <select class="form-select @error('category_id') is-invalid @enderror" id="category_id" name="category_id" required>
            <option value="">-- Pilih Kategori --</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) old('category_id', $item->category_id ?? '') === (string) $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-6">
        <label for="supplier_id" class="form-label">Supplier</label>
        <select class="form-select @error('supplier_id') is-invalid @enderror" id="supplier_id" name="supplier_id">
            <option value="">-- Tanpa Supplier --</option>
            @foreach ($suppliers as $supplier)
                <option value="{{ $supplier->id }}" @selected((string) old('supplier_id', $item->supplier_id ?? '') === (string) $supplier->id)>
                    {{ $supplier->name }}
                </option>
            @endforeach
        </select>
        @error('supplier_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-4">
        <label for="unit" class="form-label">Satuan <span class="text-danger">*</span></label>
        <input type="text" class="form-control @error('unit') is-invalid @enderror" id="unit" name="unit"
            value="{{ old('unit', $item->unit ?? '') }}" placeholder="Contoh: Rim, Pcs, Box" required>
        @error('unit')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-4">
        <label for="stock" class="form-label">Stok <span class="text-danger">*</span></label>
        <input type="number" class="form-control @error('stock') is-invalid @enderror" id="stock" name="stock"
            value="{{ old('stock', $item->stock ?? 0) }}" min="0" required>
        @error('stock')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-4">
        <label for="min_stock" class="form-label">Stok Minimum <span class="text-danger">*</span></label>
        <input type="number" class="form-control @error('min_stock') is-invalid @enderror" id="min_stock" name="min_stock"
            value="{{ old('min_stock', $item->min_stock ?? 0) }}" min="0" required>
        <div class="form-text">Batas peringatan stok menipis.</div>
        @error('min_stock')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-4">
        <label for="price" class="form-label">Harga Satuan (Rp) <span class="text-danger">*</span></label>
        <input type="number" step="0.01" class="form-control @error('price') is-invalid @enderror" id="price" name="price"
            value="{{ old('price', $item->price ?? 0) }}" min="0" required>
        @error('price')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="mt-4 d-flex gap-2">
    <button type="submit" class="btn btn-primary">
        <i class="bi bi-save me-1"></i>Simpan
    </button>
    <a href="{{ route('items.index') }}" class="btn btn-outline-secondary">Batal</a>
</div>
