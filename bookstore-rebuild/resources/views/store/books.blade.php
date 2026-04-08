@extends('layouts.app')

@section('content')
<div class="catalog-shell">
    <div class="catalog-sidebar-card">
        <div class="pill mb-3">Book Filter</div>
        <h1 class="brand-display mb-2">Discover your next read.</h1>
        <p class="text-secondary mb-4">Filter buku berdasarkan kata kunci dan kategori untuk pengalaman katalog yang lebih rapi.</p>
        <form method="GET" class="row g-3">
            <div class="col-12">
                <label class="form-label fw-semibold">Pencarian</label>
                <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari judul, penulis, publisher...">
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">Kategori</label>
                <select name="category" class="form-select">
                    <option value="">Semua kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 d-grid">
                <button class="btn btn-primary-pill">Terapkan Filter</button>
            </div>
        </form>
    </div>

    <div>
        <div class="catalog-hero-bar mb-4">
            <div>
                <div class="pill mb-2">Library</div>
                <h2 class="mb-1">Books Collection</h2>
                <p class="text-secondary mb-0">Katalog dibuat lebih visual seperti landing modern, tetapi tetap fokus ke fungsi cari dan beli.</p>
            </div>
            <div class="catalog-result-chip">{{ $books->total() }} buku ditemukan</div>
        </div>

        <div class="row g-4">
            @forelse($books as $book)
                <div class="col-md-6 col-xl-4">
                    <a href="{{ route('books.show', $book) }}" class="book-surface h-100 text-decoration-none">
                        <div class="book-surface-cover">
                            <img src="{{ $book->cover_image_url }}" alt="{{ $book->title }}" class="book-cover">
                        </div>
                        <div class="book-surface-body">
                            <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
                                <span class="pill">{{ $book->category->name }}</span>
                                <span class="book-surface-year">Stock {{ $book->stock }}</span>
                            </div>
                            <h4>{{ $book->title }}</h4>
                            <p class="book-surface-author">{{ $book->author }}</p>
                            <p class="book-surface-text">{{ \Illuminate\Support\Str::limit($book->synopsis, 88) }}</p>
                            <div class="book-surface-footer">
                                <span class="price-tag">Rp {{ number_format($book->price, 0, ',', '.') }}</span>
                                <span class="book-surface-link">Open Book</span>
                            </div>
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-12"><div class="empty-state">Buku tidak ditemukan untuk filter yang dipilih.</div></div>
            @endforelse
        </div>

        <div class="mt-4">{{ $books->links() }}</div>
    </div>
</div>
@endsection

