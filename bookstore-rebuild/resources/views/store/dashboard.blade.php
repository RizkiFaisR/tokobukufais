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
                    <span>Discover</span>
                </a>
                <a href="{{ route('books.index') }}" class="bookbase-nav-link">
                    <i class="bi bi-grid"></i>
                    <span>Category</span>
                </a>
                <a href="{{ route('orders.index') }}" class="bookbase-nav-link">
                    <i class="bi bi-collection"></i>
                    <span>My Library</span>
                </a>
                <a href="{{ route('cart.index') }}" class="bookbase-nav-link">
                    <i class="bi bi-download"></i>
                    <span>Download</span>
                </a>
                <a href="{{ route('contact') }}" class="bookbase-nav-link">
                    <i class="bi bi-headphones"></i>
                    <span>Audio Books</span>
                </a>
                <a href="{{ route('about') }}" class="bookbase-nav-link">
                    <i class="bi bi-heart"></i>
                    <span>Favourite</span>
                </a>
            </nav>

            <div class="bookbase-sidebar-divider"></div>

            <nav class="bookbase-nav bookbase-nav-secondary">
                <a href="{{ route('about') }}" class="bookbase-nav-link">
                    <i class="bi bi-gear"></i>
                    <span>Settings</span>
                </a>
                <a href="{{ route('contact') }}" class="bookbase-nav-link">
                    <i class="bi bi-chat-dots"></i>
                    <span>Support</span>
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
                    <input type="text" name="search" placeholder="Search your favourite books">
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
                            <div class="bookbase-user-role">Reader</div>
                        </div>
                        <i class="bi bi-chevron-down"></i>
                    </div>
                </div>
            </header>

            <div class="bookbase-quick-stats">
                <div class="bookbase-quick-card">
                    <span>Books</span>
                    <strong>{{ $summary['books'] }}</strong>
                </div>
                <div class="bookbase-quick-card">
                    <span>Orders</span>
                    <strong>{{ $summary['orders'] }}</strong>
                </div>
                <div class="bookbase-quick-card">
                    <span>Cart</span>
                    <strong>{{ $summary['cart'] }}</strong>
                </div>
            </div>

            <section class="bookbase-panel">
                <div class="bookbase-panel-head">
                    <div>
                        <h3>Recommended</h3>
                        <p class="bookbase-panel-text mb-0">Daftar rekomendasi tampil per baris, tetapi tetap visual dan nyaman dipindai.</p>
                    </div>
                    <a href="{{ route('books.index') }}">See All <i class="bi bi-chevron-right"></i></a>
                </div>

                <div class="bookbase-row-list">
                    @foreach($recommendedBooks as $book)
                        <a href="{{ route('books.show', $book) }}" class="bookbase-row-card text-decoration-none">
                            <div class="bookbase-row-cover">
                                <img src="{{ $book->cover_image_url }}" alt="{{ $book->title }}">
                            </div>
                            <div class="bookbase-row-main">
                                <div class="bookbase-row-top">
                                    <span class="bookbase-chip">{{ $book->category->name }}</span>
                                    <span class="bookbase-row-year">{{ $book->publish_year ?: 'New' }}</span>
                                </div>
                                <h4>{{ $book->title }}</h4>
                                <p>{{ \Illuminate\Support\Str::limit($book->synopsis, 92) }}</p>
                            </div>
                            <div class="bookbase-row-meta">
                                <span class="bookbase-row-label">Author</span>
                                <strong>{{ $book->author }}</strong>
                            </div>
                            <div class="bookbase-row-meta">
                                <span class="bookbase-row-label">Price</span>
                                <strong>Rp {{ number_format($book->price, 0, ',', '.') }}</strong>
                            </div>
                            <span class="bookbase-row-action">Open</span>
                        </a>
                    @endforeach
                </div>
            </section>

            <section class="bookbase-panel">
                <div class="bookbase-panel-head">
                    <div>
                        <h3>Latest Library</h3>
                        <p class="bookbase-panel-text mb-0">Koleksi terbaru dibuat seperti daftar premium agar lebih rapi daripada grid besar.</p>
                    </div>
                    <a href="{{ route('books.index') }}"><i class="bi bi-sliders"></i></a>
                </div>

                <div class="bookbase-category-pills">
                    <a href="{{ route('books.index') }}" class="bookbase-pill active">All</a>
                    @foreach($categories->take(7) as $category)
                        <a href="{{ route('books.index', ['category' => $category->slug]) }}" class="bookbase-pill">
                            {{ $category->name }}
                        </a>
                    @endforeach
                </div>

                <div class="bookbase-library-list">
                    @foreach($categoryBooks as $book)
                        <div class="bookbase-library-row">
                            <div class="bookbase-library-index">{{ $loop->iteration }}</div>
                            <div class="bookbase-library-info">
                                <div class="bookbase-table-title">{{ $book->title }}</div>
                                <div class="bookbase-table-subtitle">{{ $book->author }} • {{ $book->category->name }}</div>
                            </div>
                            <div class="bookbase-library-stock">{{ $book->stock }} stok</div>
                            <div>
                                <span class="bookbase-status {{ $book->stock > 0 ? 'is-ready' : 'is-empty' }}">
                                    {{ $book->stock > 0 ? 'Ready' : 'Empty' }}
                                </span>
                            </div>
                        </div>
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
                        <span>Books</span>
                    </div>
                    <div>
                        <strong>{{ $summary['orders'] }}</strong>
                        <span>Orders</span>
                    </div>
                    <div>
                        <strong>{{ $summary['cart'] }}</strong>
                        <span>Cart</span>
                    </div>
                </div>

                <p class="bookbase-highlight-text">
                    {{ \Illuminate\Support\Str::limit($highlightBook->synopsis, 210) }}
                </p>

                <div class="bookbase-highlight-actions">
                    <a href="{{ route('books.show', $highlightBook) }}" class="bookbase-read-btn">Read Now</a>
                    <form method="POST" action="{{ route('cart.store', $highlightBook) }}">
                        @csrf
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit" class="bookbase-outline-btn" aria-label="Add to cart">
                            <i class="bi bi-book"></i>
                        </button>
                    </form>
                </div>
            @endif
        </aside>
    </div>
</div>
@endsection
