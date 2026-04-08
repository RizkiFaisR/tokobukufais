@extends('layouts.app')

@section('content')
<div class="book-detail-shell">
    <div class="book-detail-cover-card">
        <div class="book-detail-cover-wrap">
            <img src="{{ $book->cover_image_url }}" alt="{{ $book->title }}" class="img-fluid w-100">
        </div>
    </div>

    <div class="book-detail-main">
        <div class="d-flex flex-wrap gap-2 mb-3">
            <span class="pill">{{ $book->category->name }}</span>
            <span class="detail-tag">{{ $book->publish_year ?: 'Latest Edition' }}</span>
        </div>
        <h1 class="section-title mb-3">{{ $book->title }}</h1>
        <p class="book-detail-subtitle mb-4">{{ $book->author }} @if($book->publisher) • {{ $book->publisher }} @endif</p>
        <p class="book-detail-summary mb-4">{{ $book->synopsis }}</p>

        <div class="detail-meta-grid mb-4">
            <div class="detail-meta-item">
                <span>Penulis</span>
                <strong>{{ $book->author }}</strong>
            </div>
            <div class="detail-meta-item">
                <span>Penerbit</span>
                <strong>{{ $book->publisher ?: '-' }}</strong>
            </div>
            <div class="detail-meta-item">
                <span>Tahun Terbit</span>
                <strong>{{ $book->publish_year ?: '-' }}</strong>
            </div>
            <div class="detail-meta-item">
                <span>Stok</span>
                <strong>{{ $book->stock }}</strong>
            </div>
        </div>

        <div class="purchase-panel mb-4">
            <div>
                <span class="purchase-label">Harga</span>
                <div class="price-tag">Rp {{ number_format($book->price, 0, ',', '.') }}</div>
            </div>
            @auth
                @if(!auth()->user()->isAdmin())
                    <form method="POST" action="{{ route('cart.store', $book) }}" class="purchase-form">
                        @csrf
                        <input type="number" min="1" max="{{ $book->stock }}" name="quantity" value="1" class="form-control">
                        <button class="btn btn-primary-pill">Tambah ke Keranjang</button>
                    </form>
                @endif
            @else
                <a href="{{ route('login') }}" class="btn btn-primary-pill">Login untuk Membeli</a>
            @endauth
        </div>
    </div>
</div>

@if($relatedBooks->isNotEmpty())
<section class="mt-5 pt-2">
    <div class="section-heading-row">
        <div>
            <div class="pill">Related Reads</div>
            <h2 class="brand-display mt-3 mb-1">Buku terkait dari kategori yang sama.</h2>
        </div>
        <a href="{{ route('books.index', ['category' => $book->category->slug]) }}" class="btn btn-soft">Lihat Kategori</a>
    </div>
    <div class="row g-4 mt-1">
        @foreach($relatedBooks as $related)
            <div class="col-md-6 col-xl-3">
                <a href="{{ route('books.show', $related) }}" class="book-surface h-100 text-decoration-none">
                    <div class="book-surface-cover">
                        <img src="{{ $related->cover_image_url }}" alt="{{ $related->title }}" class="book-cover">
                    </div>
                    <div class="book-surface-body">
                        <h4>{{ $related->title }}</h4>
                        <p class="book-surface-author">{{ $related->author }}</p>
                        <div class="book-surface-footer">
                            <span class="price-tag">Rp {{ number_format($related->price, 0, ',', '.') }}</span>
                            <span class="book-surface-link">View</span>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
</section>
@endif
@endsection
