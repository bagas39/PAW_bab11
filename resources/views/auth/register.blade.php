@extends('layout')

@section('title', 'Register')

@section('content')
<div style="max-width: 400px; margin: 2rem auto;">
    <h2 style="text-align: center; margin-bottom: 2rem;">Daftar Akun Baru</h2>

    @if ($errors->any())
        <div class="alert alert-error">
            <strong>Registrasi Gagal!</strong>
            <ul style="margin-top: 0.5rem;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('register') }}" method="POST" style="background: white; padding: 2rem; border-radius: 4px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
        @csrf

        <div style="margin-bottom: 1.5rem;">
            <label for="name" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Nama Lengkap *</label>
            <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" required autofocus style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; font-size: 1rem;">
            @error('name')
                <span style="color: #e74c3c; font-size: 0.9rem;">{{ $message }}</span>
            @enderror
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label for="email" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Email *</label>
            <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" required style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; font-size: 1rem;">
            @error('email')
                <span style="color: #e74c3c; font-size: 0.9rem;">{{ $message }}</span>
            @enderror
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label for="password" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Password (minimal 6 karakter) *</label>
            <input type="password" id="password" name="password" class="form-control" required style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; font-size: 1rem;">
            @error('password')
                <span style="color: #e74c3c; font-size: 0.9rem;">{{ $message }}</span>
            @enderror
        </div>

        <div style="margin-bottom: 2rem;">
            <label for="password_confirmation" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Konfirmasi Password *</label>
            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; font-size: 1rem;">
            @error('password_confirmation')
                <span style="color: #e74c3c; font-size: 0.9rem;">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary" style="width: 100%; margin-bottom: 1rem;">Daftar</button>

        <p style="text-align: center; color: #7f8c8d;">
            Sudah punya akun? <a href="{{ route('login') }}" style="color: #3498db; text-decoration: none;">Login di sini</a>
        </p>
    </form>
</div>
@endsection
