@extends('layouts.app')

@section('title', 'Beranda - Kesesrejo Library')

@section('content')
<div class="row mb-5">
    <div class="col-lg-8">
        <h1 class="display-4 fw-bold text-primary mb-3">
            <i class="fas fa-book-open me-3"></i>
            Selamat Datang
        </h1>
        <p class="lead text-muted mb-4">
            Perpustakaan digital lengkap dengan sistem peminjaman online.
        </p>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('books.index') }}" class="btn btn-primary btn-lg">
                <i class="fas fa-search me-2"></i>Katalog Buku
            </a>
            @auth
                <a href="{{ route('user.borrows.index') }}" class="btn btn-outline-primary btn-lg">
                    <i class="fas fa-list me-2"></i>Peminjaman Saya
                </a>
            @endauth
        </div>
    </div>
    <div class="col-lg-4">
        <img src="https://images.unsplash.com/photo-1507842217343-583bb7278b66?w=500&fit=crop" 
             class="img-fluid rounded shadow" alt="Library">
    </div>
</div>

{{-- FEATURED BOOKS --}}
<section class="mb-5">
    <div class="row">
        <div class="col-12">
            <h2 class="h3 text-center mb-4">
                <i class="fas fa-star text-warning me-2"></i>Buku Tersedia
            </h2>
        </div>
    </div>
    
    @php
        $featuredBooks = \App\Models\Book::where('status', 'available')->take(6)->get();
    @endphp
    
    @if($featuredBooks->count() > 0)
        <div class="row g-4">
            @foreach($featuredBooks as $book)
            <div class="col-md-4 col-sm-6">
                <div class="card h-100 shadow-sm hover-shadow">
                    <div class="card-body text-center p-4">
                        <div class="mb-3">
                            <i class="fas fa-book fa-3x text-primary"></i>
                        </div>
                        <h5 class="card-title fw-bold">{{ Str::limit($book->title, 25) }}</h5>
                        <p class="text-muted">{{ $book->author }}</p>
                        <span class="badge bg-success">{{ $book->category }}</span>
                        <div class="mt-3">
                            @auth
                                @if($book->stock > 0)
                                    <form action="{{ route('books.borrow', $book) }}" method="POST" style="display:inline">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-sm">
                                            <i class="fas fa-hand-holding"></i> Pinjam
                                        </button>
                                    </form>
                                @else
                                    <span class="badge bg-secondary">Stok Habis</span>
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm">Login</a>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-5">
            <i class="fas fa-books fa-5x text-muted mb-4"></i>
            <h4>Belum ada buku tersedia</h4>
            @auth
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.books.create') }}" class="btn btn-primary btn-lg">
                        <i class="fas fa-plus me-2"></i>Tambah Buku
                    </a>
                @endif
            @endauth
        </div>
    @endif
</section>
@endsection