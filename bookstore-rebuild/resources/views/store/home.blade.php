@extends('layouts.app')

@section('content')
<div class="immersive-hero mb-5">
    <div class="row g-4 align-items-center">
        <div class="col-lg-7">
            <div class="pill mb-3">Digital Bookstore Experience</div>
            <h1 class="hero-title mb-3">Find the book you're looking for, then stay for the atmosphere.</h1>
            <p class="hero-description mb-4">BookStore menggabungkan desain modern, katalog yang mudah dicari, dan pengalaman belanja buku yang terasa hangat. Cocok untuk demo tugas sekaligus nyaman dipakai seperti aplikasi sungguhan.</p>
            <div class="d-flex flex-wrap gap-3 mb-4">
                <a href="{{ route('books.index') }}" class="btn btn-primary-pill btn-lg">Explore Library</a>
                <a href="{{ route('login') }}" class="btn btn-soft btn-lg">Login & Start</a>
            </div>
            <div class="hero-feature-grid">
                <div class="hero-feature-card">
                    <span class="hero-feature-icon"><i class="bi bi-search"></i></span>
                    <div>
                        <strong>Pencarian Cepat</strong>
                        <p>Temukan buku dari judul, penulis, dan kategori dalam satu alur yang ringan.</p>
                    </div>
                </div>
                <div class="hero-feature-card">
                    <span class="hero-feature-icon"><i class="bi bi-bag-check"></i></span>
                    <div>
                        <strong>Checkout Sederhana</strong>
                        <p>User bisa login, tambah ke cart, lalu checkout dengan payment at delivery.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="hero-stack">
                <div class="hero-stat-card accent-a">
                    <span>Total Books</span>
                    <strong>{{ $stats['books'] }}</strong>
                </div>
                <div class="hero-stat-card accent-b">
                    <span>Categories</span>
                    <strong>{{ $stats['categories'] }}</strong>
                </div>
                <div class="hero-showcase-card">
                    <div class="hero-showcase-badge">Reader Favorite</div>
                    @if($featuredBooks->isNotEmpty())
                        <div class="hero-showcase-cover">
                            <img src="{{ $featuredBooks->first()->cover_image_url }}" alt="{{ $featuredBooks->first()->title }}">
                        </div>
                        <h3>{{ $featuredBooks->first()->title }}</h3>
                        <p>{{ $featuredBooks->first()->author }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<section class="content-section mb-5">
    <div class="section-heading-row">
        <div>
            <div class="pill">Featured Collection</div>
            <h2 class="brand-display mt-3 mb-2">Curated books for a better first impression.</h2>
            <p class="text-secondary mb-0">Tampilan kartu buku dibuat lebih visual, lebih ringan, dan lebih cocok untuk storefront modern.</p>
        </div>
        <a href="{{ route('books.index') }}" class="btn btn-soft">See All Books</a>
    </div>
    <div class="row g-4 mt-1">
        @forelse($featuredBooks as $book)
            <div class="col-md-6 col-xl-4">
                <a href="{{ route('books.show', $book) }}" class="book-surface h-100 text-decoration-none">
                    <div class="book-surface-cover">
                        <img src="{{ $book->cover_image_url }}" alt="{{ $book->title }}" class="book-cover">
                    </div>
                    <div class="book-surface-body">
                        <div class="d-flex justify-content-between align-items-center mb-3 gap-2">
                            <span class="pill">{{ $book->category->name }}</span>
                            <span class="book-surface-year">{{ $book->publish_year ?: 'New' }}</span>
                        </div>
                        <h4>{{ $book->title }}</h4>
                        <p class="book-surface-author">{{ $book->author }}</p>
                        <p class="book-surface-text">{{ \Illuminate\Support\Str::limit($book->synopsis, 110) }}</p>
                        <div class="book-surface-footer">
                            <span class="price-tag">Rp {{ number_format($book->price, 0, ',', '.') }}</span>
                            <span class="book-surface-link">View Detail</span>
                        </div>
                    </div>
                </a>
            </div>
        @empty
            <div class="col-12"><div class="empty-state">Belum ada buku unggulan.</div></div>
        @endforelse
    </div>
</section>

<section class="content-section soft-split-section">
    <div class="row g-4 align-items-stretch">
        <div class="col-lg-4">
            <div class="story-panel h-100">
                <div class="pill mb-3">Explore by Category</div>
                <h2 class="brand-display mb-3">Pilih suasana membaca, bukan cuma judul bukunya.</h2>
                <p class="text-secondary mb-0">Mulai dari teknologi, bisnis, fiksi, sampai pengembangan diri. Semua kategori sudah siap dipakai untuk demo dan presentasi tugas.</p>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="row g-3">
                @foreach($categories as $category)
                    <div class="col-md-6">
                        <a href="{{ route('books.index', ['category' => $category->slug]) }}" class="category-panel text-decoration-none h-100">
                            <div class="category-panel-head">
                                <span class="category-panel-index">0{{ $loop->iteration }}</span>
                                <span class="status-pill">{{ $category->books_count }} buku</span>
                            </div>
                            <h4>{{ $category->name }}</h4>
                            <p>{{ $category->description }}</p>
                            <span class="category-panel-link">Open Collection <i class="bi bi-arrow-up-right"></i></span>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endsection

