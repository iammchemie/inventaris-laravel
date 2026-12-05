@extends('layouts.app')

@section('title', 'Supplier')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <div class="page-title">Data Supplier</div>
            <div class="text-muted">Daftar pemasok barang inventaris.</div>
        </div>
        <a href="{{ route('suppliers.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>Tambah Supplier
        </a>
    </div>

    <div class="card">
        <div class="card-header">
            <form method="GET" action="{{ route('suppliers.index') }}" class="row g-2 align-items-center">
                <div class="col-sm-5 col-md-4">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control" value="{{ $search }}" placeholder="Cari nama, telepon, email...">
                    </div>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-sm btn-outline-primary">Cari</button>
                    @if ($search)
                        <a href="{{ route('suppliers.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                    @endif
                </div>
            </form>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 60px;">#</th>
                        <th>Nama Supplier</th>
                        <th>Kontak</th>
                        <th>Alamat</th>
                        <th class="text-center">Jumlah Barang</th>
                        <th class="text-end" style="width: 150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($suppliers as $supplier)
                        <tr>
                            <td>{{ $suppliers->firstItem() + $loop->index }}</td>
                            <td class="fw-semibold">{{ $supplier->name }}</td>
                            <td>
                                <div><i class="bi bi-telephone me-1 text-muted"></i>{{ $supplier->phone ?: '-' }}</div>
                                <div class="small text-muted"><i class="bi bi-envelope me-1"></i>{{ $supplier->email ?: '-' }}</div>
                            </td>
                            <td class="text-muted">{{ $supplier->address ?: '-' }}</td>
                            <td class="text-center">
                                <span class="badge bg-secondary">{{ $supplier->items_count }}</span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('suppliers.edit', $supplier) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('suppliers.destroy', $supplier) }}" method="POST" class="d-inline"
                                    onsubmit="return confirm('Hapus supplier {{ $supplier->name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Belum ada data supplier.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($suppliers->hasPages())
            <div class="card-body border-top py-3">
                {{ $suppliers->links() }}
            </div>
        @endif
    </div>
@endsection
