@extends('layouts.app')

@section('title', 'Edit Supplier')

@section('content')
    <div class="mb-3">
        <div class="page-title">Edit Supplier</div>
        <div class="text-muted">Perbarui data supplier {{ $supplier->name }}.</div>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('suppliers.update', $supplier) }}" method="POST">
                @csrf
                @method('PUT')
                @include('suppliers._form')
            </form>
        </div>
    </div>
@endsection
