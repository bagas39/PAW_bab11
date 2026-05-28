@extends('layout')

@section('title', 'Daftar Buku')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h2>Daftar Buku</h2>
    @auth
        <a href="{{ route('books.create') }}" class="btn btn-primary">+ Tambah Buku Baru</a>
    @else
        <a href="{{ route('login') }}" class="btn btn-primary">Login untuk Menambah Buku</a>
    @endauth
</div>

@if ($books->count() > 0)
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; background: white; box-shadow: 0 2px 4px rgba(0,0,0,0.1); border-radius: 4px;">
            <thead>
                <tr style="background-color: #34495e; color: white;">
                    <th style="padding: 1rem; text-align: left; border-right: 1px solid #ddd;">No</th>
                    <th style="padding: 1rem; text-align: left; border-right: 1px solid #ddd;">Judul Buku</th>
                    <th style="padding: 1rem; text-align: left; border-right: 1px solid #ddd;">Penulis</th>
                    <th style="padding: 1rem; text-align: left; border-right: 1px solid #ddd;">Tahun Terbit</th>
                    <th style="padding: 1rem; text-align: left; border-right: 1px solid #ddd;">Stok</th>
                    <th style="padding: 1rem; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($books as $index => $book)
                    <tr style="border-bottom: 1px solid #ddd; transition: background-color 0.2s;" onmouseover="this.style.backgroundColor='#f9f9f9'" onmouseout="this.style.backgroundColor='white'">
                        <td style="padding: 1rem; border-right: 1px solid #ddd;">{{ ($books->currentPage() - 1) * 10 + $loop->iteration }}</td>
                        <td style="padding: 1rem; border-right: 1px solid #ddd; font-weight: 500;">{{ $book->title }}</td>
                        <td style="padding: 1rem; border-right: 1px solid #ddd;">{{ $book->author }}</td>
                        <td style="padding: 1rem; border-right: 1px solid #ddd;">{{ $book->published_year ?? '-' }}</td>
                        <td style="padding: 1rem; border-right: 1px solid #ddd;">
                            <span style="background-color: {{ $book->quantity > 0 ? '#d4edda' : '#f8d7da' }}; padding: 0.25rem 0.5rem; border-radius: 4px;">
                                {{ $book->quantity }}
                            </span>
                        </td>
                        <td style="padding: 1rem; text-align: center;">
                            <a href="{{ route('books.show', $book) }}" class="btn btn-secondary" style="padding: 0.4rem 0.8rem; font-size: 0.9rem;">Lihat</a>
                            @auth
                                <a href="{{ route('books.edit', $book) }}" class="btn btn-primary" style="padding: 0.4rem 0.8rem; font-size: 0.9rem;">Edit</a>
                                <form action="{{ route('books.destroy', $book) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus buku ini?');" style="padding: 0.4rem 0.8rem; font-size: 0.9rem;">Hapus</button>
                                </form>
                            @endauth
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div style="margin-top: 2rem; display: flex; justify-content: center; gap: 0.5rem;">
        {{ $books->links() }}
    </div>
@else
    <div style="text-align: center; padding: 3rem; background: white; border-radius: 4px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
        <h3 style="color: #7f8c8d; margin-bottom: 1rem;">Belum ada buku tersimpan</h3>
        <p style="color: #95a5a6; margin-bottom: 2rem;">Mulai dengan menambahkan buku baru ke katalog perpustakaan</p>
        @auth
            <a href="{{ route('books.create') }}" class="btn btn-primary">Tambah Buku Pertama</a>
        @else
            <a href="{{ route('login') }}" class="btn btn-primary">Login untuk Menambah Buku</a>
        @endauth
    </div>
@endif
@endsection
