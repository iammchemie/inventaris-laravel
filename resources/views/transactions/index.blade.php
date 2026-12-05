@extends('layouts.app')

@section('title', 'Transaksi Stok')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <div class="page-title">Transaksi Stok</div>
            <div class="text-muted">Catatan barang masuk dan barang keluar.</div>
        </div>
        <a href="{{ route('transactions.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>Catat Transaksi
        </a>
    </div>

    <div class="card">
        <div class="card-header">
            <form method="GET" action="{{ route('transactions.index') }}" class="row g-2 align-items-center">
                <div class="col-sm-4 col-md-3">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control" value="{{ $search }}" placeholder="Kode atau nama barang...">
                    </div>
                </div>
                <div class="col-sm-4 col-md-3">
                    <select name="type" class="form-select form-select-sm">
                        <option value="">Semua Jenis</option>
                        <option value="masuk" @selected($type === 'masuk')>Masuk</option>
                        <option value="keluar" @selected($type === 'keluar')>Keluar</option>
                    </select>
                </div>
                <div class="col-sm-4 col-md-3">
                    <select name="item_id" class="form-select form-select-sm">
                        <option value="">Semua Barang</option>
                        @foreach ($items as $item)
                            <option value="{{ $item->id }}" @selected((string) $itemId === (string) $item->id)>
                                {{ $item->name }} ({{ $item->code }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-sm btn-outline-primary">Terapkan</button>
                    @if ($search || $type || $itemId)
                        <a href="{{ route('transactions.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                    @endif
                </div>
            </form>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 60px;">#</th>
                        <th>Tanggal</th>
                        <th>Barang</th>
                        <th>Jenis</th>
                        <th class="text-end">Jumlah</th>
                        <th>Catatan</th>
                        <th>Petugas</th>
                        <th class="text-end" style="width: 120px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transactions as $transaction)
                        <tr>
                            <td>{{ $transactions->firstItem() + $loop->index }}</td>
                            <td>{{ $transaction->transaction_date->format('d/m/Y') }}</td>
                            <td>
                                <div class="fw-semibold">{{ $transaction->item->name }}</div>
                                <div class="text-muted small">{{ $transaction->item->code }} &middot; {{ $transaction->item->category->name }}</div>
                            </td>
                            <td>
                                @if ($transaction->isIncoming())
                                    <span class="badge bg-success"><i class="bi bi-arrow-down-left me-1"></i>Masuk</span>
                                @else
                                    <span class="badge bg-danger"><i class="bi bi-arrow-up-right me-1"></i>Keluar</span>
                                @endif
                            </td>
                            <td class="text-end fw-semibold {{ $transaction->isIncoming() ? 'text-success' : 'text-danger' }}">
                                {{ $transaction->isIncoming() ? '+' : '-' }}{{ number_format($transaction->quantity, 0, ',', '.') }}
                                {{ $transaction->item->unit }}
                            </td>
                            <td class="text-muted">{{ $transaction->note ?: '-' }}</td>
                            <td>{{ $transaction->user->name }}</td>
                            <td class="text-end">
                                <a href="{{ route('transactions.edit', $transaction) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('transactions.destroy', $transaction) }}" method="POST" class="d-inline"
                                    onsubmit="return confirm('Hapus transaksi ini? Stok barang akan disesuaikan kembali.')">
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
                            <td colspan="8" class="text-center text-muted py-4">Belum ada transaksi stok.</td>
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
