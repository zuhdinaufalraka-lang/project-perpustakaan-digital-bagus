@extends('layouts.app')

@section('title', 'Beranda - Perpus Raka')

@section('content')

<!-- HERO -->
<div class="row align-items-center mb-5">
    
    <div class="col-lg-7">
        <h1 class="fw-bold display-5 mb-3">
            📚 Perpustakaan Digital
        </h1>
        <p class="text-muted mb-4">
            Pinjam buku dengan cepat, mudah, dan tanpa ribet langsung dari rumah.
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

    <div class="col-lg-5 text-center">
        <img src="https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?w=600"
             class="img-fluid rounded shadow">
    </div>

</div>


<!-- BUKU TERSEDIA -->
<section>

    <h3 class="mb-4 fw-bold">
        ⭐ Buku Tersedia
    </h3>

    @php
        $books = \App\Models\Book::where('status','available')->latest()->take(8)->get();
    @endphp

    @if($books->count())

        <div class="list-group shadow-sm">

            @foreach($books as $book)
            <div class="list-group-item d-flex justify-content-between align-items-center">

                <div>
                    <h6 class="mb-1 fw-bold">{{ $book->title }}</h6>
                    <small class="text-muted">
                        {{ $book->author }} • {{ $book->category }}
                    </small>
                </div>

                <div class="d-flex align-items-center gap-2">

                    {{-- STATUS SAJA (TANPA TOMBOL PINJAM) --}}
                    @if($book->stock > 0)
                        <span class="badge bg-success">Tersedia</span>
                    @else
                        <span class="badge bg-secondary">Habis</span>
                    @endif

                </div>

            </div>
            @endforeach

        </div>

    @else

        <div class="text-center py-5">
            <h5 class="text-muted">Belum ada buku tersedia</h5>
        </div>

    @endif

</section>

@endsection