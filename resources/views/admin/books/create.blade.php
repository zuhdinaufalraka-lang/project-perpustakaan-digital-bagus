@extends('layouts.app')

@section('title', 'Tambah Buku Baru')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card shadow-lg border-0">
            <div class="card-header bg-white border-0 pb-0">
                <h2 class="mb-4">
                    <i class="fas fa-plus-circle text-success me-2"></i>
                    Tambah Buku Baru
                </h2>
            </div>
            <div class="card-body p-0">
                <form action="{{ route('admin.books.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="row g-4">

                        <!-- FORM FIELDS -->
                        <div class="col-md-8">
                            <!-- JUDUL -->
                            <div class="mb-8">
                                <label class="form-label fw-bold">📖 Judul Buku <span class="text-danger">*</span></label>
                                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" 
                                       value="{{ old('title') }}" required maxlength="255" placeholder="Contoh: Laravel 10 Pemula">
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- PENULIS -->
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">✍️ Penulis <span class="text-danger">*</span></label>
                                    <input type="text" name="author" class="form-control @error('author') is-invalid @enderror" 
                                           value="{{ old('author') }}" required maxlength="255">
                                    @error('author')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">📱 ISBN <span class="text-danger">*</span></label>
                                    <input type="text" name="isbn" class="form-control @error('isbn') is-invalid @enderror" 
                                           value="{{ old('isbn') }}" required placeholder="978-1234567890">
                                    @error('isbn')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- KATEGORI & TANGGAL -->
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">📂 Kategori <span class="text-danger">*</span></label>
                                    <select name="category" class="form-select @error('category') is-invalid @enderror" required>
                                        <option value="">Pilih Kategori</option>
                                        <option value="Teknologi" {{ old('category') == 'Teknologi' ? 'selected' : '' }}>Teknologi</option>
                                        <option value="Fiksi" {{ old('category') == 'Fiksi' ? 'selected' : '' }}>Fiksi</option>
                                        <option value="Non-Fiksi" {{ old('category') == 'Non-Fiksi' ? 'selected' : '' }}>Non-Fiksi</option>
                                        <option value="Sejarah" {{ old('category') == 'Sejarah' ? 'selected' : '' }}>Sejarah</option>
                                        <option value="Agama" {{ old('category') == 'Agama' ? 'selected' : '' }}>Agama</option>
                                        <option value="Sains" {{ old('category') == 'Sains' ? 'selected' : '' }}>Sains</option>
                                    </select>
                                    @error('category')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">📅 Tanggal Terbit <span class="text-danger">*</span></label>
                                    <input type="date" name="publish_date" class="form-control @error('publish_date') is-invalid @enderror" 
                                           value="{{ old('publish_date') }}" required max="{{ now()->format('Y-m-d') }}">
                                    @error('publish_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- DESKRIPSI -->
                            <div class="mb-4">
                                <label class="form-label fw-bold">📄 Deskripsi <span class="text-danger">*</span></label>
                                <textarea name="description" rows="4" class="form-control @error('description') is-invalid @enderror" 
                                          placeholder="Sinopsis buku..." required>{{ old('description') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- FILE PDF & STOK -->
                            <div class="row g-3 mb-4">
                                <div class="col-md-8">
                                    <label class="form-label fw-bold">📕 File PDF (Opsional)</label>
                                    <input type="file" name="file_path" class="form-control" accept=".pdf">
                                    <small class="text-muted">Max 10MB - PDF only</small>
                                    @error('file_path')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">📦 Stok <span class="text-danger">*</span></label>
                                    <input type="number" name="stock" class="form-control @error('stock') is-invalid @enderror" 
                                           value="{{ old('stock', 1) }}" min="1" max="100" required>
                                    @error('stock')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- BUTTONS -->
                    <div class="card-footer bg-white border-top pt-4">
                        <div class="d-flex gap-3 justify-content-end">
                            <a href="{{ route('admin.books.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Kembali
                            </a>
                            <button type="submit" class="btn btn-success btn-lg px-4">
                                <i class="fas fa-save me-2"></i>Simpan Buku
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
.cover-preview:hover { border-color: #0d6efd !important; background-color: #f8f9ff; }
.hover-shadow:hover { box-shadow: 0 10px 30px rgba(0,0,0,0.15) !important; }
</style>
@endsection