@extends('layout.app')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Daftar Post</h2>
        <a href="{{ route('posts.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Post
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            @if($posts->isEmpty())
                <div class="alert alert-info text-center">Belum ada post.</div>
            @else
                <table class="table table-bordered table-striped text-center align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th class="text-center">Judul</th>
                            <th class="text-center">Penulis</th>
                            <th class="text-center">Tanggal</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($posts as $post)
                        <tr>
                            <td class="text-center align-middle">{{ $post->title }}</td>
                            <td class="text-center align-middle">{{ $post->account->name }}</td>
                            <td class="text-center align-middle">{{ \Carbon\Carbon::parse($post->date)->format('d/m/Y H:i') }}</td>
                            <td class="text-center align-middle">
                                <a href="{{ route('posts.edit', $post->idpost) }}" class="btn btn-sm btn-warning mb-1">
                                    <i class="bi bi-pencil-square"></i> 
                                </a>
                                <form action="{{ route('posts.destroy', $post->idpost) }}" method="POST" class="d-inline mb-1">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus post ini?')">
                                        <i class="bi bi-trash"></i> 
                                    </button>
                                </form>
                                <a href="{{ route('posts.show', $post->idpost) }}" class="btn btn-sm btn-info mb-1">
                                    <i class="bi bi-eye"></i> 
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
