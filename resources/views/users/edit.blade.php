@extends('layouts.app')

@section('title', 'Edit Pengguna')

@section('content')
    <div class="mb-3">
        <div class="page-title">Edit Pengguna</div>
        <div class="text-muted">Perbarui data akun {{ $user->name }}.</div>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('users.update', $user) }}" method="POST">
                @csrf
                @method('PUT')
                @include('users._form')
            </form>
        </div>
    </div>
@endsection
