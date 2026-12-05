@php($category = $category ?? null)

<div class="row g-3">
    <div class="col-md-6">
        <label for="name" class="form-label">Nama Kategori <span class="text-danger">*</span></label>
        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
            value="{{ old('name', $category->name ?? '') }}" placeholder="Contoh: Elektronik" required>
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-6">
        <label for="description" class="form-label">Deskripsi</label>
        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description"
            rows="3" placeholder="Keterangan singkat kategori">{{ old('description', $category->description ?? '') }}</textarea>
        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="mt-4 d-flex gap-2">
    <button type="submit" class="btn btn-primary">
        <i class="bi bi-save me-1"></i>Simpan
    </button>
    <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary">Batal</a>
</div>
