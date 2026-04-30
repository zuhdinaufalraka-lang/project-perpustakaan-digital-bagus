@extends('layouts.app')

@section('title', 'Katalog Buku')

@section('content')

<h2 class="mb-4">Katalog Buku ({{ $books->total() }})</h2>

<!-- SEARCH -->
<form method="GET" class="mb-4">
    <div class="row g-2">
        <div class="col-md-6">
            <input type="text" name="search" class="form-control"
                placeholder="Cari buku..." value="{{ request('search') }}">
        </div>
        <div class="col-md-3">
            <select name="category" class="form-select">
                <option value="">Semua Kategori</option>
                <option value="Teknologi">Teknologi</option>
                <option value="Fiksi">Fiksi</option>
                <option value="Sejarah">Sejarah</option>
                <option value="Agama">Agama</option>
                <option value="Sains">Sains</option>
            </select>
        </div>
        <div class="col-md-3">
            <button class="btn btn-primary w-100">Cari</button>
        </div>
    </div>
</form>

<!-- LIST BUKU -->
<div class="row">
    @forelse($books as $book)
        <div class="col-md-4 mb-3">
            <div class="card h-100">
                <div class="card-body">
                    <h5>{{ $book->title }}</h5>
                    <p class="mb-1 text-muted">{{ $book->author }}</p>
                    <p class="small">{{ Str::limit($book->description, 80) }}</p>

                    <p class="mb-2">
                        <strong>{{ $book->category }}</strong> |
                        {{ $book->status == 'available' ? 'Tersedia' : 'Dipinjam' }}
                    </p>

                    <a href="{{ route('books.show', $book) }}" class="btn btn-sm btn-outline-primary">
                        Detail
                    </a>

                    @auth
                        @if($book->status == 'available' && $book->stock > 0)
                            <form action="{{ route('books.borrow', $book) }}" method="POST" class="mt-2">
                                @csrf
                                <button class="btn btn-sm btn-success w-100">Pinjam</button>
                            </form>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    @empty
        <p class="text-center">Buku tidak ditemukan</p>
    @endforelse
</div>

<!-- PAGINATION -->
<div class="mt-4">
    {{ $books->links() }}
</div>

@endsection