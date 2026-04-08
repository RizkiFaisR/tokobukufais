@extends('layouts.app')

@section('content')
<div class="hero-panel p-4 p-lg-5 mb-5">
    <div class="row align-items-center g-4 g-lg-5">
        <div class="col-lg-7 position-relative">
            <span class="pill mb-3">BookStore Laravel + XAMPP</span>
            <h1 class="section-title mb-3">Temukan bacaan yang terasa personal, bukan sekadar daftar produk.</h1>
            <p class="fs-5 text-secondary mb-4">BookStore menggabungkan katalog buku, desain hangat, dan alur belanja yang jelas. Cocok untuk demo tugas Junior Web Developer sekaligus nyaman dipakai seperti toko buku sungguhan.</p>
            <div class="d-flex flex-wrap gap-3 mt-4">
                <a href="{{ route('books.index') }}" class="btn btn-success btn-lg">Jelajahi Buku</a>
                <a href="{{ route('about') }}" class="btn btn-outline-dark btn-lg">Tentang Kami</a>
            </div>
            <div class="feature-list mt-4 pt-2">
                <div class="feature-item"><span class="feature-badge">01</span><div><div class="fw-bold">Katalog rapi dan mudah dicari</div><div class="text-secondary small">Filter kategori, pencarian, dan detail buku yang informatif.</div></div></div>
                <div class="feature-item"><span class="feature-badge">02</span><div><div class="fw-bold">Checkout sederhana</div><div class="text-secondary small">User cukup login, tambah ke cart, lalu konfirmasi pengiriman.</div></div></div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="row g-3">
                <div class="col-6">
                    <div class="soft-card metric-card p-4 h-100">
                        <div class="text-secondary">Total Buku</div>
                        <div class="metric-value">{{ $stats['books'] }}</div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="soft-card metric-card p-4 h-100">
                        <div class="text-secondary">Kategori</div>
                        <div class="metric-value">{{ $stats['categories'] }}</div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="soft-card highlight-panel p-4 h-100">
                        <div class="pill bg-transparent border border-light-subtle text-white mb-3">Pengalaman belanja</div>
                        <div class="fs-4 brand-display mb-2">Desain storefront dan dashboard admin dalam satu aplikasi.</div>
                        <p class="text-secondary mb-0">Admin bisa mengelola buku, kategori, user, pesanan, dan pesan tanpa berpindah alur.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="mb-5">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <div class="pill">Pilihan Editor</div>
            <h2 class="brand-display fs-1 mt-3 mb-1">Buku Unggulan</h2>
            <p class="text-secondary mb-0">Kurasi cepat untuk pembaca yang ingin langsung menemukan judul menarik.</p>
        </div>
        <a href="{{ route('books.index') }}" class="btn btn-outline-success">Lihat Semua</a>
    </div>
    <div class="row g-4">
        @forelse($featuredBooks as $book)
            <div class="col-md-6 col-xl-4">
                <div class="card book-card h-100">
                    <img src="{{ $book->cover_image_url }}" alt="{{ $book->title }}" class="card-img-top book-cover">
                    <div class="card-body p-4 d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                            <span class="pill">{{ $book->category->name }}</span>
                            <span class="small text-secondary">Stok {{ $book->stock }}</span>
                        </div>
                        <h4 class="mb-2">{{ $book->title }}</h4>
                        <p class="text-secondary mb-2">{{ $book->author }}</p>
                        <p class="small text-secondary mb-4">{{ \Illuminate\Support\Str::limit($book->synopsis, 110) }}</p>
                        <div class="mt-auto d-flex justify-content-between align-items-center gap-3">
                            <div class="price-tag">Rp {{ number_format($book->price, 0, ',', '.') }}</div>
                            <a href="{{ route('books.show', $book) }}" class="btn btn-dark">Detail</a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12"><div class="empty-state">Belum ada buku unggulan.</div></div>
        @endforelse
    </div>
</section>

<section class="row g-4 align-items-stretch">
    <div class="col-lg-4">
        <div class="info-banner p-4 p-lg-5 h-100">
            <div class="pill bg-transparent border border-light-subtle text-white mb-3">Kategori Populer</div>
            <h2 class="brand-display mb-3">Belanja sesuai minat dan suasana membaca.</h2>
            <p class="text-secondary mb-0">Mulai dari teknologi sampai pengembangan diri, semuanya disusun supaya mudah dinavigasi.</p>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="row g-3">
            @foreach($categories as $category)
                <div class="col-md-6">
                    <div class="soft-card p-4 h-100">
                        <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                            <div>
                                <h4 class="mb-1">{{ $category->name }}</h4>
                                <p class="text-secondary small mb-0">{{ $category->description }}</p>
                            </div>
                            <span class="icon-badge">{{ $loop->iteration }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <span class="status-pill">{{ $category->books_count }} buku</span>
                            <a href="{{ route('books.index', ['category' => $category->slug]) }}" class="btn btn-outline-success btn-sm">Lihat Koleksi</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection

