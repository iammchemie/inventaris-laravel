@extends('layouts.guest')

@section('title', 'Akses Ditolak')

@section('content')
    <div class="card login-card shadow-lg text-center">
        <div class="card-body p-4 p-md-5">
            <i class="bi bi-shield-lock display-4 text-danger"></i>
            <h1 class="h4 fw-bold mt-3">Akses Ditolak</h1>
            <p class="text-muted">Anda tidak memiliki hak akses untuk membuka halaman ini.</p>
            <a href="{{ route('dashboard') }}" class="btn btn-primary mt-2">Kembali ke Dashboard</a>
        </div>
    </div>
@endsection
