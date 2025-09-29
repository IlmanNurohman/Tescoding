@extends('layout.app')

@section('content')
<div class="container mt-4">
    <div class="card shadow">
        <div class="card-header bg-dark text-white">
            <h3>{{ $post->title }}</h3>
            <small>oleh {{ $post->account->name }} | {{ \Carbon\Carbon::parse($post->date)->format('d/m/Y H:i') }}</small>
        </div>
        <div class="card-body">
            <p>{{ $post->content }}</p>
        </div>
        <div class="card-footer d-flex justify-content-between">
            <a href="{{ route('posts.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
            @if(session()->has('username') && (session('role') === 'admin' || session('username') === $post->username))
                <a href="{{ route('posts.edit', $post->idpost) }}" class="btn btn-warning">
                    <i class="bi bi-pencil-square"></i> Edit
                </a>
                <form action="{{ route('posts.destroy', $post->idpost) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus post ini?')">
                        <i class="bi bi-trash"></i> Hapus
                    </button>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection
