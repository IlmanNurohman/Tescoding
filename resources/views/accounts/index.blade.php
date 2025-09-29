@extends('layout.app')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Daftar Akun</h2>
        <a href="{{ route('accounts.create') }}" class="btn btn-primary">
            <i class="bi bi-person-plus"></i> Tambah Akun
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            @if($accounts->isEmpty())
                <div class="alert alert-info">Belum ada akun.</div>
            @else
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th class="text-center">Username</th>
                            <th class="text-center">Nama</th>
                            <th class="text-center">Role</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($accounts as $acc)
                        <tr>
                            <td class="text-center">{{ $acc->username }}</td>
                            <td class="text-center">{{ $acc->name }}</td>
                            <td class="text-center">
                                <span class="badge bg-{{ $acc->role == 'admin' ? 'danger' : 'info' }}">
                                    {{ ucfirst($acc->role) }}
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('accounts.edit', $acc->username) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil-square"></i> 
                                </a>
                                <form action="{{ route('accounts.destroy', $acc->username) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus akun ini?')">
                                        <i class="bi bi-trash"></i> 
                                    </button>
                                </form>
                                 <a href="{{ route('accounts.edit', $acc->username) }}" class="btn btn-sm btn-info">
                                    <i class="bi bi-eye"></i></i> 
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
</div>
@endsection
