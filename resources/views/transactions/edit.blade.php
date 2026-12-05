@extends('layouts.app')

@section('title', 'Edit Transaksi')

@section('content')
    <div class="mb-3">
        <div class="page-title">Edit Transaksi Stok</div>
        <div class="text-muted">Perubahan transaksi akan menyesuaikan stok barang secara otomatis.</div>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('transactions.update', $transaction) }}" method="POST">
                @csrf
                @method('PUT')
                @include('transactions._form')
            </form>
        </div>
    </div>
@endsection
