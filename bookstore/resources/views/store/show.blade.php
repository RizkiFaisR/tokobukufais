@extends('layouts.app')

@section('content')
<div class="row g-4 g-lg-5 align-items-start">
    <div class="col-lg-4">
        <div class="cover-frame">
            <img src="{{ $book->cover_image_url }}" alt="{{ $book->title }}" class="img-fluid w-100">
        </div>
    </div>
    <div class="col-lg-8">
        <span class="pill">{{ $book->category->name }}</span>
        <h1 class="section-title mt-3 mb-3">{{ $book->title }}</h1>
        <p class="fs-5 text-secondary mb-4">{{ $book->synopsis }}</p>

        <div class="detail-meta mb-4">
            <div class="detail-meta-item">
                <div class="small text-secondary mb-1">Penulis</div>
                <div class="fw-bold">{{ $book->author }}</div>
            </div>
            <div class="detail-meta-item">
                <div class="small text-secondary mb-1">Penerbit</div>
                <div class="fw-bold">{{ $book->publisher ?: '-' }}</div>
            </div>
            <div class="detail-meta-item">
                <div class="small text-secondary mb-1">Tahun Terbit</div>
                <div class="fw-bold">{{ $book->publish_year ?: '-' }}</div>
            </div>
        </div>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 soft-card p-4 mb-4">
            <div>
                <div class="small text-secondary">Harga</div>
                <div class="price-tag">Rp {{ number_format($book->price, 0, ',', '.') }}</div>
            </div>
            <div>
                <div class="small text-secondary">Ketersediaan</div>
                <div class="status-pill">Stok tersedia: {{ $book->stock }}</div>
            </div>
        </div>

        @auth
            @if(!auth()->user()->isAdmin())
                <div class="soft-card p-4">
                    @if($book->stock > 0)
                        <form method="POST" action="{{ route('cart.store', $book) }}" class="row g-3 align-items-end">
                            @csrf
                            <div class="col-sm-4">
                                <label class="form-label fw-semibold">Jumlah</label>
                                <input type="number" min="1" max="{{ $book->stock }}" name="quantity" value="1" class="form-control">
                            </div>
                            <div class="col-sm-8 d-grid d-sm-flex justify-content-sm-end">
                                <button class="btn btn-success">Tambah ke Keranjang</button>
                            </div>
                        </form>
                    @else
                        <div class="d-flex justify-content-between align-items-center gap-3 flex-wrap">
                            <div>
                                <div class="fw-bold">Stok buku sedang habis</div>
                                <div class="text-secondary small">Silakan pilih judul lain atau tunggu admin memperbarui stok.</div>
                            </div>
                            <button class="btn btn-outline-secondary" type="button" disabled>Belum tersedia</button>
                        </div>
                    @endif
                </div>
            @endif
        @else
            <a href="{{ route('login') }}" class="btn btn-success btn-lg">Login untuk Membeli</a>
        @endauth
    </div>
</div>

@if($relatedBooks->isNotEmpty())
<section class="mt-5 pt-3">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <div class="pill">Rekomendasi</div>
            <h2 class="brand-display fs-1 mt-3 mb-1">Buku Terkait</h2>
        </div>
        <a href="{{ route('books.index', ['category' => $book->category->slug]) }}" class="btn btn-outline-dark">Lihat Kategori</a>
    </div>
    <div class="row g-4">
        @foreach($relatedBooks as $related)
            <div class="col-md-6 col-xl-3">
                <div class="card book-card h-100">
                    <img src="{{ $related->cover_image_url }}" alt="{{ $related->title }}" class="card-img-top book-cover">
                    <div class="card-body p-4">
                        <h5 class="mb-2">{{ $related->title }}</h5>
                        <p class="small text-secondary mb-3">{{ $related->author }}</p>
                        <a href="{{ route('books.show', $related) }}" class="btn btn-dark btn-sm">Lihat</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>
@endif
@endsection

