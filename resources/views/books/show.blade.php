@extends('layouts.app')

@section('title', $book->title)

@section('content')
<div class="row g-5">
    <!-- BOOK COVER -->
    <div class="col-lg-4">
        <div class="card shadow-lg border-0 h-100">
            <div class="card-img-top position-relative overflow-hidden" style="height: 400px;">
                @if($book->cover_image && Storage::disk('public')->exists($book->cover_image))
                    <img src="{{ Storage::url($book->cover_image) }}" class="img-fluid w-100 h-100 object-fit-cover">
                @else
                    <div class="d-flex align-items-center justify-content-center h-100 bg-light">
                        <i class="fas fa-book fa-5x text-muted"></i>
                    </div>
                @endif
            </div>
            @if($book->file_path)
                <div class="card-footer bg-white">
                    <a href="{{ Storage::url($book->file_path) }}" class="btn btn-outline-primary w-100" target="_blank">
                        <i class="fas fa-download me-2"></i>Download PDF
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- BOOK INFO -->
    <div class="col-lg-8">
        <div class="card shadow-lg border-0 h-100">
            <div class="card-body p-5">
                <h1 class="display-5 fw-bold mb-4">{{ $book->title }}</h1>
                
                <div class="row mb-4">
                    <div class="col-md-6">
                        <p><strong><i class="fas fa-user me-2 text-muted"></i>Penulis:</strong> {{ $book->author }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong><i class="fas fa-tag me-2 text-muted"></i>Kategori:</strong> 
                            <span class="badge bg-info fs-6 px-3 py-2">{{ $book->category }}</span>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <p><strong><i class="fas fa-calendar me-2 text-muted"></i>Terbit:</strong> {{ $book->publish_date->format('d F Y') }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong><i class="fas fa-barcode me-2 text-muted"></i>ISBN:</strong> {{ $book->isbn }}</p>
                    </div>
                </div>

                <div class="mb-4">
                    <h5><i class="fas fa-align-left me-2"></i>Sinopsis</h5>
                    <p class="lead text-muted">{{ $book->description }}</p>
                </div>

                <!-- STATUS & ACTION -->
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <div class="d-flex align-items-center gap-3">
                            <div>
                                <h4 class="mb-1">{{ $book->stock }}</h4>
                                <small class="text-muted">Stok tersedia</small>
                            </div>
                            <span class="badge fs-5 px-4 py-3 bg-{{ $book->status == 'available' ? 'success' : 'warning' }}">
                                {{ $book->status == 'available' ? 'Tersedia' : 'Dipinjam' }}
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6 text-md-end mt-3 mt-md-0">
                        @auth
                            @if($book->status == 'available' && $book->stock > 0)
                                <form action="{{ route('books.borrow', $book) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-lg px-5">
                                        <i class="fas fa-hand-holding me-3"></i>
                                        Pinjam Buku Ini
                                    </button>
                                </form>
                            @else
                                <button class="btn btn-lg px-5 {{ $book->stock > 0 ? 'btn-secondary' : 'btn-outline-secondary' }}" disabled>
                                    <i class="fas fa-ban me-2"></i>
                                    {{ $book->stock > 0 ? 'Sedang Dipinjam' : 'Stok Habis' }}
                                </button>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="btn btn-lg btn-primary px-5">
                                <i class="fas fa-sign-in-alt me-2"></i>Login untuk Pinjam
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection