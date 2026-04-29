@extends('layouts.app')

@section('title', 'Peminjaman Saya')

@section('content')
<div class="row mb-4">
    <div class="col">
        <h1 class="h3 mb-0">
            <i class="fas fa-list me-2 text-primary"></i>
            Peminjaman Saya
        </h1>
        <p class="text-muted">Status peminjaman buku Anda</p>
    </div>
</div>

<!-- STATS -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-center bg-primary text-white">
            <div class="card-body">
                <i class="fas fa-hand-holding fa-3x mb-2"></i>
                <h3>{{ $borrows->where('status', 'borrowed')->count() }}</h3>
                <small>Dipinjam</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center bg-success text-white">
            <div class="card-body">
                <i class="fas fa-check fa-3x mb-2"></i>
                <h3>{{ $borrows->where('status', 'returned')->count() }}</h3>
                <small>Dikembalikan</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center bg-danger text-white">
            <div class="card-body">
                <i class="fas fa-clock fa-3x mb-2"></i>
                <h3>{{ $borrows->where('status', 'overdue')->count() }}</h3>
                <small>Terlambat</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center bg-info text-white">
            <div class="card-body">
                <i class="fas fa-history fa-3x mb-2"></i>
                <h3>{{ $borrows->count() }}</h3>
                <small>Total</small>
            </div>
        </div>
    </div>
</div>

<!-- BORROW TABLE -->
<div class="card shadow-lg">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th width="70">Cover</th>
                    <th>Buku</th>
                    <th>Tgl Pinjam</th>
                    <th>Tgl Jatuh Tempo</th>
                    <th>Status</th>
                    <th width="150">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($borrows as $borrow)
                <tr class="align-middle">
                    <td>
                        @if($borrow->book->cover_image)
                            <img src="{{ Storage::url($borrow->book->cover_image) }}" 
                                 class="rounded" width="50" height="70">
                        @else
                            <i class="fas fa-book fa-2x text-muted"></i>
                        @endif
                    </td>
                    <td>
                        <strong>{{ $borrow->book->title }}</strong>
                        <br><small class="text-muted">{{ $borrow->book->author }}</small>
                    </td>
                    <td>
                        <span class="badge bg-light text-dark">{{ $borrow->borrow_date->format('d/m/Y') }}</span>
                    </td>
                    <td>
                        @if($borrow->due_date->isPast())
                            <span class="badge bg-danger">
                                {{ $borrow->due_date->format('d/m/Y') }} 
                                <i class="fas fa-exclamation-triangle ms-1"></i>
                            </span>
                        @else
                            <span class="badge bg-info">{{ $borrow->due_date->format('d/m/Y') }}</span>
                        @endif
                    </td>
                    <td>
                        @switch($borrow->status)
                            @case('borrowed')
                                <span class="badge bg-warning text-dark">Dipinjam</span>
                                @break
                            @case('returned')
                                <span class="badge bg-success">Dikembalikan</span>
                                @break
                            @case('overdue')
                                <span class="badge bg-danger">
                                    <i class="fas fa-clock me-1"></i>Terlambat
                                </span>
                                @break
                        @endswitch
                    </td>
                    <td>
                        @if($borrow->status == 'borrowed')
                            <form action="{{ route('books.return', $borrow->book) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-success btn-sm" 
                                        onclick="return confirm('Kembalikan buku {{ $borrow->book->title }}?')">
                                    <i class="fas fa-undo me-1"></i>Kembalikan
                                </button>
                            </form>
                        @else
                            <span class="badge bg-secondary">Selesai</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-5">
                        <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
                        <h5>Belum ada peminjaman</h5>
                        <a href="{{ route('books.index') }}" class="btn btn-primary">
                            <i class="fas fa-book me-2"></i>Cari Buku
                        </a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection