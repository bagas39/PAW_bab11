@extends('layout')

@section('title', $book->title)

@section('content')
<div style="max-width: 800px; margin: 0 auto;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h2>{{ $book->title }}</h2>
        <a href="{{ route('books.index') }}" class="btn btn-secondary">Kembali ke Daftar</a>
    </div>

    <div style="background: white; padding: 2rem; border-radius: 4px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); margin-bottom: 2rem;">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 2rem;">
            <div>
                <h3 style="color: #7f8c8d; font-size: 0.9rem; margin-bottom: 0.5rem;">PENULIS</h3>
                <p style="font-size: 1.1rem; font-weight: 500;">{{ $book->author }}</p>
            </div>
            <div>
                <h3 style="color: #7f8c8d; font-size: 0.9rem; margin-bottom: 0.5rem;">TAHUN TERBIT</h3>
                <p style="font-size: 1.1rem; font-weight: 500;">{{ $book->published_year ?? 'Tidak tersedia' }}</p>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 2rem;">
            <div>
                <h3 style="color: #7f8c8d; font-size: 0.9rem; margin-bottom: 0.5rem;">ISBN</h3>
                <p style="font-size: 1.1rem; font-weight: 500;">{{ $book->isbn ?? 'Tidak tersedia' }}</p>
            </div>
            <div>
                <h3 style="color: #7f8c8d; font-size: 0.9rem; margin-bottom: 0.5rem;">STOK TERSEDIA</h3>
                <p style="font-size: 1.1rem; font-weight: 500; color: {{ $book->quantity > 0 ? '#27ae60' : '#e74c3c' }};">{{ $book->quantity }} Eksemplar</p>
            </div>
        </div>

        @if ($book->description)
            <div style="margin-bottom: 2rem;">
                <h3 style="color: #7f8c8d; font-size: 0.9rem; margin-bottom: 0.5rem;">DESKRIPSI</h3>
                <p style="line-height: 1.6; color: #555;">{{ $book->description }}</p>
            </div>
        @endif

        <div style="display: flex; gap: 1rem; padding-top: 1rem; border-top: 1px solid #ddd;">
            <p style="color: #7f8c8d; font-size: 0.9rem;">
                Dibuat: {{ $book->created_at->format('d/m/Y H:i') }}
                @if ($book->updated_at != $book->created_at)
                    | Diubah: {{ $book->updated_at->format('d/m/Y H:i') }}
                @endif
            </p>
        </div>
    </div>

    @auth
        <div style="display: flex; gap: 1rem;">
            <a href="{{ route('books.edit', $book) }}" class="btn btn-primary" style="flex: 1; text-align: center;">✏️ Edit Buku</a>
            <form action="{{ route('books.destroy', $book) }}" method="POST" style="flex: 1;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus buku ini?');" style="width: 100%;">🗑️ Hapus Buku</button>
            </form>
        </div>
    @else
        <div style="background: #f0f0f0; padding: 1.5rem; border-radius: 4px; text-align: center;">
            <p style="color: #7f8c8d; margin-bottom: 1rem;">Anda harus login untuk mengedit atau menghapus buku</p>
            <a href="{{ route('login') }}" class="btn btn-primary">Login Sekarang</a>
        </div>
    @endauth
</div>
@endsection
