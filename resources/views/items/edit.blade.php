@extends('layouts.app')

@section('title', 'Edit Barang')

@section('content')
    <div class="mb-3">
        <div class="page-title">Edit Barang</div>
        <div class="text-muted">Perbarui data barang {{ $item->name }}.</div>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('items.update', $item) }}" method="POST">
                @csrf
                @method('PUT')
                @include('items._form')
            </form>
        </div>
    </div>
@endsection
