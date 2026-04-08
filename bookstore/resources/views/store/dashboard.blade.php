@extends('layouts.app')

@section('content')
@php
    $highlightBook = $highlightBook ?? $recommendedBooks->first();
@endphp

<div class="bookbase-shell">
    <div class="bookbase-frame">
        <aside class="bookbase-sidebar">
            <div class="bookbase-brand">
                <span class="bookbase-brand-mark"><i class="bi bi-book"></i></span>
                <span>BookStore</span>
            </div>

            <nav class="bookbase-nav">
                <a href="{{ route('dashboard') }}" class="bookbase-nav-link active">
                    <i class="bi bi-house-door"></i>
                    <span>Beranda</span>
                </a>
                <a href="{{ route('books.index') }}" class="bookbase-nav-link">
                    <i class="bi bi-grid"></i>
                    <span>Katalog Buku</span>
                </a>
                <a href="{{ route('orders.index') }}" class="bookbase-nav-link">
                    <i class="bi bi-collection"></i>
                    <span>Pesanan Saya</span>
                </a>
                <a href="{{ route('cart.index') }}" class="bookbase-nav-link">
                    <i class="bi bi-cart3"></i>
                    <span>Keranjang</span>
                </a>
                <a href="{{ route('contact') }}" class="bookbase-nav-link">
                    <i class="bi bi-chat-dots"></i>
                    <span>Hubungi Admin</span>
                </a>
                <a href="{{ route('about') }}" class="bookbase-nav-link">
                    <i class="bi bi-info-circle"></i>
                    <span>Tentang Kami</span>
                </a>
            </nav>

            <div class="bookbase-sidebar-divider"></div>

            <nav class="bookbase-nav bookbase-nav-secondary">
                <a href="{{ route('about') }}" class="bookbase-nav-link">
                    <i class="bi bi-gear"></i>
                    <span>Profil Toko</span>
                </a>
                <a href="{{ route('contact') }}" class="bookbase-nav-link">
                    <i class="bi bi-chat-dots"></i>
                    <span>Bantuan</span>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="bookbase-nav-link bookbase-nav-button">
                        <i class="bi bi-box-arrow-right"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </nav>
        </aside>

        <section class="bookbase-main">
            <header class="bookbase-topbar">
                <form action="{{ route('books.index') }}" method="GET" class="bookbase-search">
                    <i class="bi bi-search"></i>
                    <input type="text" name="search" placeholder="Cari buku favorit Anda">
                </form>

                <div class="bookbase-profile-wrap">
                    <button type="button" class="bookbase-icon-chip" aria-label="Notifications">
                        <i class="bi bi-bell"></i>
                        <span class="bookbase-dot"></span>
                    </button>

                    <div class="bookbase-user-chip">
                        <span class="bookbase-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                        <div>
                            <div class="bookbase-user-name">{{ auth()->user()->name }}</div>
                            <div class="bookbase-user-role">User BookStore</div>
                        </div>
                        <i class="bi bi-chevron-down"></i>
                    </div>
                </div>
            </header>

            <section class="bookbase-panel">
                <div class="bookbase-panel-head">
                    <h3>Rekomendasi Buku</h3>
                    <a href="{{ route('books.index') }}">Lihat semua <i class="bi bi-chevron-right"></i></a>
                </div>

                <div class="bookbase-recommended-grid">
                    @foreach($recommendedBooks as $book)
                        <a href="{{ route('books.show', $book) }}" class="bookbase-book-card">
                            <div class="bookbase-book-cover">
                                <img src="{{ $book->cover_image_url }}" alt="{{ $book->title }}">
                            </div>
                            <div class="bookbase-book-title">{{ \Illuminate\Support\Str::limit($book->title, 22) }}</div>
                            <div class="bookbase-book-author">{{ \Illuminate\Support\Str::limit($book->author, 20) }}</div>
                        </a>
                    @endforeach
                </div>
            </section>

            <section class="bookbase-panel">
                <div class="bookbase-panel-head">
                    <h3>Jelajahi Kategori</h3>
                    <a href="{{ route('books.index') }}"><i class="bi bi-sliders"></i></a>
                </div>

                <div class="bookbase-category-pills">
                    <a href="{{ route('books.index') }}" class="bookbase-pill active">Semua</a>
                    @foreach($categories->take(7) as $category)
                        <a href="{{ route('books.index', ['category' => $category->slug]) }}" class="bookbase-pill">
                            {{ $category->name }}
                        </a>
                    @endforeach
                </div>

                <div class="bookbase-categories-grid">
                    @foreach($categoryBooks as $book)
                        <a href="{{ route('books.show', $book) }}" class="bookbase-mini-card">
                            <div class="bookbase-mini-cover {{ $loop->first ? 'featured' : '' }}">
                                <img src="{{ $book->cover_image_url }}" alt="{{ $book->title }}">
                                @if($loop->first)
                                    <span class="bookbase-mini-badge">
                                        <i class="bi bi-heart-fill"></i>
                                    </span>
                                @endif
                            </div>
                            <div class="bookbase-mini-title">{{ \Illuminate\Support\Str::limit($book->title, 18) }}</div>
                            <div class="bookbase-mini-author">{{ \Illuminate\Support\Str::limit($book->author, 18) }}</div>
                        </a>
                    @endforeach
                </div>
            </section>
        </section>

        <aside class="bookbase-highlight">
            @if($highlightBook)
                <div class="bookbase-highlight-cover">
                    <img src="{{ $highlightBook->cover_image_url }}" alt="{{ $highlightBook->title }}">
                </div>

                <h4>{{ $highlightBook->title }}</h4>
                <p class="bookbase-highlight-author">{{ $highlightBook->author }}</p>

                <div class="bookbase-stars">
                    <span>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-half"></i>
                    </span>
                    <strong>4.8</strong>
                </div>

                <div class="bookbase-metrics">
                    <div>
                        <strong>{{ $summary['books'] }}</strong>
                        <span>Katalog</span>
                    </div>
                    <div>
                        <strong>{{ $summary['orders'] }}</strong>
                        <span>Pesanan</span>
                    </div>
                    <div>
                        <strong>{{ $summary['cart'] }}</strong>
                        <span>Keranjang</span>
                    </div>
                </div>

                <p class="bookbase-highlight-text">
                    {{ \Illuminate\Support\Str::limit($highlightBook->synopsis, 210) }}
                </p>

                <div class="bookbase-highlight-actions">
                    <a href="{{ route('books.show', $highlightBook) }}" class="bookbase-read-btn">Lihat Detail</a>
                    @if($highlightBook->stock > 0)
                        <form method="POST" action="{{ route('cart.store', $highlightBook) }}">
                            @csrf
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" class="bookbase-outline-btn" aria-label="Tambah ke keranjang">
                                <i class="bi bi-cart-plus"></i>
                            </button>
                        </form>
                    @else
                        <button type="button" class="bookbase-outline-btn" aria-label="Stok habis" disabled>
                            <i class="bi bi-x-lg"></i>
                        </button>
                    @endif
                </div>
            @endif
        </aside>
    </div>
</div>
@endsection
