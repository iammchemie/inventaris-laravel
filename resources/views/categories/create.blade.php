@extends('layouts.app')

@section('title', 'Tambah Kategori')

@section('content')
    <div class="mb-3">
        <div class="page-title">Tambah Kategori</div>
        <div class="text-muted">Isi data kategori barang baru.</div>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('categories.store') }}" method="POST">
                @csrf
                @include('categories._form')
            </form>
        </div>
    </div>
@endsection
