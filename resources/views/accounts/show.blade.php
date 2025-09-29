@extends('layout.app')

@section('content')
<div class="container mt-4">
    <div class="card shadow">
        <div class="card-header bg-dark text-white">
            <h3>Detail Akun: {{ $account->username }}</h3>
        </div>
        <div class="card-body">
            <p><strong>Nama Lengkap:</strong> {{ $account->name }}</p>
            <p><strong>Role:</strong> {{ $account->role }}</p>
        </div>
        <div class="card-footer d-flex justify-content-between">
            <a href="{{ route('accounts.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
            <a href="{{ route('accounts.edit', $account->username) }}" class="btn btn-warning">
                <i class="bi bi-pencil-square"></i> Edit
            </a>
        </div>
    </div>
</div>
@endsection
