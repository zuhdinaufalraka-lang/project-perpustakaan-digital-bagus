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
        @if(auth()->user()->isAdmin())
            <div class="col-auto">
                <a href="{{ route('admin.books.create') }}" class="btn btn-success">
                    <i class="fas fa-plus me-2"></i>Tambah Buku
                </a>
            </div>
        @endif
    @endauth
</div>

<!-- SEARCH & FILTER -->
<form method="GET" class="card shadow-sm mb-4">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-lg-5">
                <label class="form-label">🔍 Cari Buku</label>
                <input type="text" name="search" class="form-control" 
                       placeholder="Judul, penulis, ISBN..." 
                       value="{{ request('search') }}">
            </div>
            <div class="col-lg-3">
                <label class="form-label">📂 Kategori</label>
                <select name="category" class="form-select">
                    <option value="">Semua Kategori</option>
                    <option value="Teknologi" {{ request('category') == 'Teknologi' ? 'selected' : '' }}>Teknologi</option>
                    <option value="Fiksi" {{ request('category') == 'Fiksi' ? 'selected' : '' }}>Fiksi</option>
                    <option value="Sejarah" {{ request('category') == 'Sejarah' ? 'selected' : '' }}>Sejarah</option>
                    <option value="Agama" {{ request('category') == 'Agama' ? 'selected' : '' }}>Agama</option>
                    <option value="Sains" {{ request('category') == 'Sains' ? 'selected' : '' }}>Sains</option>
                </select>
            </div>
            <div class="col-lg-2">
                <label class="form-label">&nbsp;</label>
                <div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search me-2"></i>Cari
                    </button>
                </div>
            </div>
            <div class="col-lg-2">
                <label class="form-label">&nbsp;</label>
                <div>
                    <a href="{{ route('books.index') }}" class="btn btn-outline-secondary w-100">Reset</a>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- BOOKS GRID -->
<div class="row g-4">
    @forelse($books as $book)
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="card h-100 shadow-sm hover-shadow">
                {{-- Cover --}}
                <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                    @if($book->cover_image && Storage::disk('public')->exists($book->cover_image))
                        <img src="{{ Storage::url($book->cover_image) }}" class="img-fluid" style="max-height: 200px;">
                    @else
                        <i class="fas fa-book fa-4x text-muted"></i>
                    @endif
                </div>
                
                {{-- Content --}}
                <div class="card-body pb-3">
                    <h6 class="card-title fw-bold mb-2">{{ Str::limit($book->title, 35) }}</h6>
                    <p class="card-text mb-2">
                        <small class="text-muted">
                            <i class="fas fa-user me-1"></i>{{ $book->author }}
                        </small>
                    </p>
                    <p class="small text-muted mb-2">{{ Str::limit($book->description, 60) }}</p>
                    
                    {{-- Badges --}}
                    <div class="mb-3">
                        <span class="badge bg-info me-1">{{ $book->category }}</span>
                        <span class="badge bg-{{ $book->status == 'available' ? 'success' : 'warning' }}">
                            {{ $book->status == 'available' ? 'Tersedia' : 'Dipinjam' }}
                        </span>
                        @if($book->stock > 1)
                            <span class="badge bg-light text-dark border">{{ $book->stock }} stok</span>
                        @endif
                    </div>
                </div>
                
                {{-- Action Buttons --}}
                <div class="card-footer bg-transparent pt-0 border-top">
                    <div class="d-grid gap-1">
                        <a href="{{ route('books.show', $book) }}" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-eye me-1"></i>Detail
                        </a>
                        @auth
                            @if($book->status == 'available' && $book->stock > 0)
                                <form action="{{ route('books.borrow', $book) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm">
                                        <i class="fas fa-hand-holding me-1"></i>Pinjam
                                    </button>
                                </form>
                            @else
                                <button class="btn btn-secondary btn-sm" disabled>
                                    <i class="fas fa-ban me-1"></i>{{ $book->stock > 0 ? 'Sedang Dipinjam' : 'Stok Habis' }}
                                </button>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="btn btn-outline-secondary btn-sm">
                                <i class="fas fa-sign-in-alt me-1"></i>Login
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="text-center py-5">
                <i class="fas fa-search fa-5x text-muted mb-4"></i>
                <h4>Buku tidak ditemukan</h4>
                <p class="text-muted">Coba ubah kata kunci pencarian</p>
                <a href="{{ route('books.index') }}" class="btn btn-primary">
                    <i class="fas fa-arrow-left me-2"></i>Kembali
                </a>
            </div>
        </div>
    @endforelse
</div>

<!-- PAGINATION -->
<div class="row mt-5">
    <div class="col-12">
        {{ $books->appends(request()->query())->links() }}
    </div>
</div>

<style>
.hover-shadow:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,0.15) !important; transition: all 0.3s; }
</style>
@endsection