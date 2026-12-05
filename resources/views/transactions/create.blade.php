@extends('layouts.app')

@section('title', 'Catat Transaksi')

@section('content')
    <div class="mb-3">
        <div class="page-title">Catat Transaksi Stok</div>
        <div class="text-muted">Stok barang akan otomatis bertambah atau berkurang sesuai transaksi.</div>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('transactions.store') }}" method="POST">
                @csrf
                @include('transactions._form')
            </form>
        </div>
    </div>
@endsection
