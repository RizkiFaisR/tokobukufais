@extends('layouts.app')

@section('content')
@include('partials.page-header', [
    'eyebrow' => 'Katalog',
    'title' => 'Cari Buku Favoritmu',
    'description' => 'Gunakan pencarian judul, penulis, atau filter kategori untuk menemukan buku yang paling relevan.',
])

<div class="catalog-toolbar p-4 mb-4">
    <form method="GET" class="row g-3 align-items-end">
        <div class="col-lg-6">
            <label class="form-label fw-semibold">Pencarian</label>
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari judul, penulis, publisher...">
        </div>
        <div class="col-lg-4">
            <label class="form-label fw-semibold">Kategori</label>
            <select name="category" class="form-select">
                <option value="">Semua kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-lg-2 d-grid">
            <button class="btn btn-success">Cari Sekarang</button>
        </div>
    </form>
</div>

<div class="row g-4">
    @forelse($books as $book)
        <div class="col-md-6 col-xl-3">
            <div class="card book-card h-100">
                <img src="{{ $book->cover_image_url }}" alt="{{ $book->title }}" class="card-img-top book-cover">
                <div class="card-body p-4 d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                        <span class="pill">{{ $book->category->name }}</span>
                        <span class="small text-secondary">{{ $book->publish_year ?: 'Edisi Baru' }}</span>
                    </div>
                    <h5 class="mb-2">{{ $book->title }}</h5>
                    <p class="text-secondary small mb-2">{{ $book->author }} • Stok {{ $book->stock }}</p>
                    <p class="small text-secondary mb-4">{{ \Illuminate\Support\Str::limit($book->synopsis, 88) }}</p>
                    <div class="mt-auto d-flex justify-content-between align-items-center gap-2">
                        <span class="price-tag">Rp {{ number_format($book->price, 0, ',', '.') }}</span>
                        <a href="{{ route('books.show', $book) }}" class="btn btn-dark btn-sm">Detail</a>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="empty-state">Buku tidak ditemukan untuk filter yang dipilih.</div></div>
    @endforelse
</div>

<div class="mt-4">{{ $books->links() }}</div>
@endsection

