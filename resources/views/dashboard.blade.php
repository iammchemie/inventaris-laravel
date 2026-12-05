@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="mb-4">
        <div class="page-title">Selamat datang, {{ auth()->user()->name }}</div>
        <div class="text-muted">Ringkasan persediaan barang saat ini.</div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-muted small">Total Barang</div>
                        <div class="fs-3 fw-bold">{{ number_format($totalItems, 0, ',', '.') }}</div>
                    </div>
                    <span class="stat-icon bg-primary bg-opacity-10 text-primary"><i class="bi bi-box-seam"></i></span>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-muted small">Total Stok</div>
                        <div class="fs-3 fw-bold">{{ number_format($totalStock, 0, ',', '.') }}</div>
                    </div>
                    <span class="stat-icon bg-success bg-opacity-10 text-success"><i class="bi bi-stack"></i></span>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-muted small">Stok Menipis</div>
                        <div class="fs-3 fw-bold text-danger">{{ number_format($lowStockCount, 0, ',', '.') }}</div>
                    </div>
                    <span class="stat-icon bg-danger bg-opacity-10 text-danger"><i class="bi bi-exclamation-triangle"></i></span>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-muted small">Nilai Persediaan</div>
                        <div class="fs-5 fw-bold">Rp {{ number_format($stockValue, 0, ',', '.') }}</div>
                    </div>
                    <span class="stat-icon bg-warning bg-opacity-10 text-warning"><i class="bi bi-cash-stack"></i></span>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-clock-history me-1"></i>Transaksi Terbaru</span>
                    <a href="{{ route('transactions.index') }}" class="btn btn-sm btn-outline-primary">Lihat semua</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Barang</th>
                                <th>Jenis</th>
                                <th class="text-end">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentTransactions as $transaction)
                                <tr>
                                    <td>{{ $transaction->transaction_date->format('d/m/Y') }}</td>
                                    <td>
                                        <div class="fw-semibold">{{ $transaction->item->name }}</div>
                                        <div class="text-muted small">{{ $transaction->item->code }}</div>
                                    </td>
                                    <td>
                                        @if ($transaction->isIncoming())
                                            <span class="badge bg-success">Masuk</span>
                                        @else
                                            <span class="badge bg-danger">Keluar</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        {{ number_format($transaction->quantity, 0, ',', '.') }}
                                        {{ $transaction->item->unit }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">Belum ada transaksi stok.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-exclamation-triangle me-1"></i>Barang Stok Menipis</span>
                    <a href="{{ route('items.index', ['stock_status' => 'low']) }}" class="btn btn-sm btn-outline-primary">Lihat semua</a>
                </div>
                <div class="list-group list-group-flush">
                    @forelse ($lowStockItems as $item)
                        <a href="{{ route('items.show', $item) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-semibold">{{ $item->name }}</div>
                                <div class="text-muted small">{{ $item->code }} &middot; {{ $item->category->name }}</div>
                            </div>
                            <span class="badge {{ $item->isOutOfStock() ? 'bg-danger' : 'bg-warning text-dark' }} rounded-pill">
                                {{ $item->stock }} {{ $item->unit }}
                            </span>
                        </a>
                    @empty
                        <div class="list-group-item text-center text-muted py-4">Semua stok barang aman.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mt-1">
        <div class="col-md-6">
            <div class="stat-card d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small">Kategori</div>
                    <div class="fs-5 fw-bold">{{ $totalCategories }} kategori</div>
                </div>
                <a href="{{ route('categories.index') }}" class="btn btn-sm btn-outline-primary">Kelola</a>
            </div>
        </div>
        <div class="col-md-6">
            <div class="stat-card d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small">Supplier</div>
                    <div class="fs-5 fw-bold">{{ $totalSuppliers }} supplier</div>
                </div>
                <a href="{{ route('suppliers.index') }}" class="btn btn-sm btn-outline-primary">Kelola</a>
            </div>
        </div>
    </div>
@endsection
