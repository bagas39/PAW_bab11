@extends('layout')

@section('title', 'Selamat Datang - Sistem Manajemen Buku')

@section('content')
<div style="text-align: center; padding: 4rem 2rem;">
    <h1 style="font-size: 2.5rem; margin-bottom: 1rem; color: #2c3e50;">📚 Sistem Manajemen Buku</h1>
    <p style="font-size: 1.2rem; color: #7f8c8d; margin-bottom: 1rem;">Katalog Perpustakaan Digital</p>
    <p style="color: #95a5a6; margin-bottom: 2rem; max-width: 600px; margin-left: auto; margin-right: auto;">
        Selamat datang di sistem manajemen buku perpustakaan kami. Anda dapat melihat katalog buku yang tersedia, 
        atau login untuk membuat, mengedit, dan menghapus data buku.
    </p>

    <div style="display: flex; justify-content: center; gap: 1rem; margin: 2rem 0; flex-wrap: wrap;">
        <a href="{{ route('books.index') }}" class="btn btn-primary" style="padding: 0.75rem 2rem; font-size: 1.1rem;">Lihat Daftar Buku</a>
        @auth
            <p style="color: #7f8c8d; padding-top: 0.75rem;">Terlogin sebagai: <strong>{{ auth()->user()->name }}</strong></p>
        @else
            <a href="{{ route('login') }}" class="btn btn-secondary" style="padding: 0.75rem 2rem; font-size: 1.1rem;">Login</a>
        @endauth
    </div>

</div>
@endsection
