@extends('layouts.app')

@section('title', 'Tambah Supplier')

@section('content')
    <div class="mb-3">
        <div class="page-title">Tambah Supplier</div>
        <div class="text-muted">Isi data supplier baru.</div>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('suppliers.store') }}" method="POST">
                @csrf
                @include('suppliers._form')
            </form>
        </div>
    </div>
@endsection
