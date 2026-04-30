@extends('layouts.app')

@section('title', 'Katalog Buku')

@section('content')

<!-- HEADER -->
<div class="row mb-4 align-items-center">
    <div class="col">
        <h1 class="h2 mb-0">
            <i class="fas fa-book me-2 text-primary"></i>
            Katalog Buku ({{ $books->total() }} Buku)
        </h1>
    </div>

    @auth
        @if(auth()->user()->role === 'admin')
            <div class="col-auto">
                <a href="{{ route('admin.books.create') }}" class="btn btn-success">
                    <i class="fas fa-plus me-2"></i>Tambah Buku
                </a>
            </div>
        @endif
    @endauth
</div>

<!-- SEARCH -->
<form method="GET" class="card shadow-sm mb-4">
    <div class="card-body">
        <div class="row g-3">

            <div class="col-lg-5">
                <input type="text" name="search" class="form-control"
                       placeholder="Cari buku..."
                       value="{{ request('search') }}">
            </div>

            <div class="col-lg-3">
                <select name="category" class="form-select">
                    <option value="">Semua Kategori</option>
                    <option value="Teknologi">Teknologi</option>
                    <option value="Fiksi">Fiksi</option>
                    <option value="Sejarah">Sejarah</option>
                    <option value="Agama">Agama</option>
                    <option value="Sains">Sains</option>
                </select>
            </div>

            <div class="col-lg-2">
                <button class="btn btn-primary w-100">Cari</button>
            </div>

            <div class="col-lg-2">
                <a href="{{ route('books.index') }}" class="btn btn-outline-secondary w-100">
                    Reset
                </a>
            </div>

        </div>
    </div>
</form>

<!-- TABLE -->
<div class="card shadow-sm">
    <div class="card-body p-0">

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">
                    <tr>
                        <th>Judul</th>
                        <th>Penulis</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Stok</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                @forelse($books as $book)
                    <tr>
                        <td>{{ $book->title }}</td>
                        <td>{{ $book->author }}</td>

                        <td>
                            <span class="badge bg-info">{{ $book->category }}</span>
                        </td>

                        <td>
                            <span class="badge bg-{{ $book->status == 'available' ? 'success' : 'secondary' }}">
                                {{ $book->status == 'available' ? 'Tersedia' : 'Dipinjam' }}
                            </span>
                        </td>

                        <td>{{ $book->stock }}</td>

                        <td>
                            <div class="d-flex gap-1 justify-content-center">

                                <a href="{{ route('books.show', $book) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    Detail
                                </a>

                                @auth

                                    <!-- 🔥 ADMIN -->
                                    @if(auth()->user()->role === 'admin')



                                        <form action="{{ route('admin.books.destroy', $book) }}"
                                              method="POST"
                                              onsubmit="return confirm('Hapus buku ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button class="btn btn-sm btn-danger">
                                                Hapus
                                            </button>
                                        </form>

                                    @else

                                        <!-- 🔥 USER -->
                                        @if($book->status == 'available' && $book->stock > 0)
                                            <form action="{{ route('books.borrow', $book) }}"
                                                  method="POST">
                                                @csrf
                                                <button class="btn btn-sm btn-success">
                                                    Pinjam
                                                </button>
                                            </form>
                                        @else
                                            <button class="btn btn-sm btn-secondary" disabled>
                                                Habis
                                            </button>
                                        @endif

                                    @endif

                                @endauth

                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4">
                            Buku tidak ditemukan
                        </td>
                    </tr>
                @endforelse
                </tbody>

            </table>
        </div>

    </div>
</div>

<!-- PAGINATION -->
<div class="mt-4">
    {{ $books->appends(request()->query())->links() }}
</div>

@endsection