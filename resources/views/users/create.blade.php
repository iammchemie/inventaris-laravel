@extends('layouts.app')

@section('title', 'Tambah Pengguna')

@section('content')
    <div class="mb-3">
        <div class="page-title">Tambah Pengguna</div>
        <div class="text-muted">Buat akun baru untuk mengakses aplikasi.</div>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('users.store') }}" method="POST">
                @csrf
                @include('users._form')
            </form>
        </div>
    </div>
@endsection
