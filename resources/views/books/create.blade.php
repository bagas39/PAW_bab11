@extends('layout')

@section('title', 'Tambah Buku Baru')

@section('content')
<div style="max-width: 600px; margin: 0 auto;">
    <h2 style="margin-bottom: 2rem;">Tambah Buku Baru</h2>

    @if ($errors->any())
        <div class="alert alert-error">
            <strong>Gagal menyimpan buku!</strong>
            <ul style="margin-top: 0.5rem;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('books.store') }}" method="POST" style="background: white; padding: 2rem; border-radius: 4px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
        @csrf

        <div style="margin-bottom: 1.5rem;">
            <label for="title" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Judul Buku *</label>
            <input type="text" id="title" name="title" class="form-control" value="{{ old('title') }}" required style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; font-size: 1rem;">
            @error('title')
                <span style="color: #e74c3c; font-size: 0.9rem;">{{ $message }}</span>
            @enderror
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label for="author" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Penulis *</label>
            <input type="text" id="author" name="author" class="form-control" value="{{ old('author') }}" required style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; font-size: 1rem;">
            @error('author')
                <span style="color: #e74c3c; font-size: 0.9rem;">{{ $message }}</span>
            @enderror
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label for="description" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Deskripsi</label>
            <textarea id="description" name="description" rows="5" style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; font-size: 1rem; font-family: inherit;">{{ old('description') }}</textarea>
            @error('description')
                <span style="color: #e74c3c; font-size: 0.9rem;">{{ $message }}</span>
            @enderror
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem;">
            <div>
                <label for="published_year" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Tahun Terbit</label>
                <input type="number" id="published_year" name="published_year" value="{{ old('published_year') }}" min="1000" max="{{ date('Y') }}" style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; font-size: 1rem;">
                @error('published_year')
                    <span style="color: #e74c3c; font-size: 0.9rem;">{{ $message }}</span>
                @enderror
            </div>
            <div>
                <label for="isbn" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">ISBN</label>
                <input type="text" id="isbn" name="isbn" value="{{ old('isbn') }}" style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; font-size: 1rem;">
                @error('isbn')
                    <span style="color: #e74c3c; font-size: 0.9rem;">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div style="margin-bottom: 2rem;">
            <label for="quantity" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Stok *</label>
            <input type="number" id="quantity" name="quantity" class="form-control" value="{{ old('quantity', 0) }}" min="0" required style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; font-size: 1rem;">
            @error('quantity')
                <span style="color: #e74c3c; font-size: 0.9rem;">{{ $message }}</span>
            @enderror
        </div>

        <div style="display: flex; gap: 1rem;">
            <button type="submit" class="btn btn-primary" style="flex: 1;">Simpan Buku</button>
            <a href="{{ route('books.index') }}" class="btn btn-secondary" style="flex: 1; text-align: center;">Batal</a>
        </div>
    </form>
</div>
@endsection
