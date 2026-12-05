@extends('layouts.app')

@section('title', 'Detail Barang')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <div class="page-title">{{ $item->name }}</div>
            <div class="text-muted">Kode {{ $item->code }}</div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('transactions.create', ['item_id' => $item->id]) }}" class="btn btn-primary">
                <i class="bi bi-arrow-left-right me-1"></i>Catat Transaksi
            </a>
            <a href="{{ route('items.edit', $item) }}" class="btn btn-outline-primary">
                <i class="bi bi-pencil me-1"></i>Edit
            </a>
            <a href="{{ route('items.index') }}" class="btn btn-outline-secondary">Kembali</a>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-header">Informasi Barang</div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-5 text-muted fw-normal">Kode</dt>
                        <dd class="col-7"><code>{{ $item->code }}</code></dd>

                        <dt class="col-5 text-muted fw-normal">Nama</dt>
                        <dd class="col-7 fw-semibold">{{ $item->name }}</dd>

                        <dt class="col-5 text-muted fw-normal">Kategori</dt>
                        <dd class="col-7">{{ $item->category->name }}</dd>

                        <dt class="col-5 text-muted fw-normal">Supplier</dt>
                        <dd class="col-7">{{ $item->supplier->name ?? '-' }}</dd>

                        <dt class="col-5 text-muted fw-normal">Satuan</dt>
                        <dd class="col-7">{{ $item->unit }}</dd>

                        <dt class="col-5 text-muted fw-normal">Harga Satuan</dt>
                        <dd class="col-7">Rp {{ number_format($item->price, 0, ',', '.') }}</dd>

                        <dt class="col-5 text-muted fw-normal">Stok Minimum</dt>
                        <dd class="col-7">{{ $item->min_stock }} {{ $item->unit }}</dd>
                    </dl>
                </div>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="row g-3 h-100">
                <div class="col-sm-6">
                    <div class="stat-card">
                        <div class="text-muted small">Stok Saat Ini</div>
                        <div class="fs-2 fw-bold">{{ number_format($item->stock, 0, ',', '.') }} <span class="fs-6 fw-normal">{{ $item->unit }}</span></div>
                        @if ($item->isOutOfStock())
                            <span class="badge bg-danger">Stok habis</span>
                        @elseif ($item->isLowStock())
                            <span class="badge bg-warning text-dark">Stok menipis</span>
                        @else
                            <span class="badge bg-success">Stok aman</span>
                        @endif
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="stat-card">
                        <div class="text-muted small">Nilai Persediaan</div>
                        <div class="fs-2 fw-bold">Rp {{ number_format($item->stock * $item->price, 0, ',', '.') }}</div>
                        <div class="text-muted small">stok &times; harga satuan</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><i class="bi bi-clock-history me-1"></i>Riwayat Transaksi Stok</div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Tanggal</th>
                        <th>Jenis</th>
                        <th class="text-end">Jumlah</th>
                        <th>Catatan</th>
                        <th>Dicatat oleh</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transactions as $transaction)
                        <tr>
                            <td>{{ $transaction->transaction_date->format('d/m/Y') }}</td>
                            <td>
                                @if ($transaction->isIncoming())
                                    <span class="badge bg-success">Masuk</span>
                                @else
                                    <span class="badge bg-danger">Keluar</span>
                                @endif
                            </td>
                            <td class="text-end">{{ number_format($transaction->quantity, 0, ',', '.') }} {{ $item->unit }}</td>
                            <td class="text-muted">{{ $transaction->note ?: '-' }}</td>
                            <td>{{ $transaction->user->name }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Belum ada transaksi untuk barang ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($transactions->hasPages())
            <div class="card-body border-top py-3">
                {{ $transactions->links() }}
            </div>
        @endif
    </div>
@endsection
