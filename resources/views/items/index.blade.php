@extends('layouts.app')

@section('title', 'Data Barang')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <div class="page-title">Data Barang</div>
            <div class="text-muted">Daftar seluruh barang yang tersimpan di gudang.</div>
        </div>
        <a href="{{ route('items.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>Tambah Barang
        </a>
    </div>

    <div class="card">
        <div class="card-header">
            <form method="GET" action="{{ route('items.index') }}" class="row g-2 align-items-center">
                <div class="col-sm-4 col-md-3">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control" value="{{ $search }}" placeholder="Kode atau nama barang...">
                    </div>
                </div>
                <div class="col-sm-4 col-md-3">
                    <select name="category_id" class="form-select form-select-sm">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected((string) $categoryId === (string) $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-4 col-md-3">
                    <select name="stock_status" class="form-select form-select-sm">
                        <option value="">Semua Status Stok</option>
                        <option value="low" @selected($stockStatus === 'low')>Stok Menipis</option>
                        <option value="empty" @selected($stockStatus === 'empty')>Stok Habis</option>
                    </select>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-sm btn-outline-primary">Terapkan</button>
                    @if ($search || $categoryId || $stockStatus)
                        <a href="{{ route('items.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                    @endif
                </div>
            </form>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 60px;">#</th>
                        <th>Kode</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Supplier</th>
                        <th class="text-center">Stok</th>
                        <th class="text-end">Harga</th>
                        <th class="text-end" style="width: 160px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $item)
                        <tr>
                            <td>{{ $items->firstItem() + $loop->index }}</td>
                            <td><code>{{ $item->code }}</code></td>
                            <td class="fw-semibold">{{ $item->name }}</td>
                            <td>{{ $item->category->name }}</td>
                            <td class="text-muted">{{ $item->supplier->name ?? '-' }}</td>
                            <td class="text-center">
                                @if ($item->isOutOfStock())
                                    <span class="badge bg-danger">{{ $item->stock }} {{ $item->unit }}</span>
                                @elseif ($item->isLowStock())
                                    <span class="badge bg-warning text-dark">{{ $item->stock }} {{ $item->unit }}</span>
                                @else
                                    <span class="badge bg-success">{{ $item->stock }} {{ $item->unit }}</span>
                                @endif
                            </td>
                            <td class="text-end">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                            <td class="text-end">
                                <a href="{{ route('items.show', $item) }}" class="btn btn-sm btn-outline-secondary" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('items.edit', $item) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('items.destroy', $item) }}" method="POST" class="d-inline"
                                    onsubmit="return confirm('Hapus barang {{ $item->name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">Belum ada data barang.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($items->hasPages())
            <div class="card-body border-top py-3">
                {{ $items->links() }}
            </div>
        @endif
    </div>
@endsection
