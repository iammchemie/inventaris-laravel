@extends('layouts.app')

@section('title', 'Edit Kategori')

@section('content')
    <div class="mb-3">
        <div class="page-title">Edit Kategori</div>
        <div class="text-muted">Perbarui data kategori {{ $category->name }}.</div>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('categories.update', $category) }}" method="POST">
                @csrf
                @method('PUT')
                @include('categories._form')
            </form>
        </div>
    </div>
@endsection
