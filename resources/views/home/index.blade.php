@extends('layout.app')

@section('content')
<div class="container mt-4">
    @if(session()->has('username'))
        <h3>Selamat Datang, {{ session('name') }}!</h3>
        <p>Role and sebagai: {{ session('role') }}</p>
    @else
        <h3>Selamat Datang di Blog Test</h3>
        <p>Silakan login untuk mengakses fitur lengkap.</p>
    @endif
</div>
@endsection
