@extends('layouts.app')

@section('title', 'Tambah Barang')

@section('content')
    <div class="mb-3">
        <div class="page-title">Tambah Barang</div>
        <div class="text-muted">Isi data barang baru beserta stok awalnya.</div>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('items.store') }}" method="POST">
                @csrf
                @include('items._form')
            </form>
        </div>
    </div>
@endsection
