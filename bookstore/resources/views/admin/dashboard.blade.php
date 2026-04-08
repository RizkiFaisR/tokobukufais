@extends('layouts.app')

@section('content')
<div class="admin-dashboard-shell">
    <div class="row g-4">
        <div class="col-xl-9">
            <div class="dashboard-panel p-4 p-lg-4 mb-4">
                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
                    <div>
                        <h3 class="mb-1">Recommended</h3>
                        <p class="text-secondary mb-0">Pilihan buku terbaik untuk ditampilkan di dashboard admin.</p>
                    </div>
                    <a href="{{ route('admin.books.index') }}" class="btn btn-outline-dark btn-sm">See All</a>
                </div>

                <div class="dashboard-book-grid">
                    @foreach($recommendedBooks as $book)
                        <a href="{{ route('admin.books.index') }}#edit-book-{{ $book->id }}" class="dashboard-book-card text-decoration-none">
                            <div class="dashboard-book-cover-wrap">
                                <img src="{{ $book->cover_image_url }}" alt="{{ $book->title }}" class="dashboard-book-cover">
                            </div>
                            <div class="dashboard-book-body">
                                <div class="dashboard-book-title">{{ $book->title }}</div>
                                <div class="dashboard-book-author">{{ $book->author }}</div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="dashboard-panel p-4 p-lg-4 mb-4">
                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
                    <div>
                        <h3 class="mb-1">Categories</h3>
                        <p class="text-secondary mb-0">Kategori aktif dan buku terbaru yang sudah ada di katalog.</p>
                    </div>
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-dark btn-sm"><i class="bi bi-grid"></i></a>
                </div>

                <div class="d-flex flex-wrap gap-2 mb-4">
                    <span class="dashboard-tab active">All</span>
                    @foreach($categories->take(6) as $category)
                        <span class="dashboard-tab">{{ $category->name }}</span>
                    @endforeach
                </div>

                <div class="dashboard-book-grid dashboard-book-grid-small">
                    @foreach($categoryBooks as $book)
                        <a href="{{ route('admin.books.index') }}#edit-book-{{ $book->id }}" class="dashboard-book-card text-decoration-none">
                            <div class="dashboard-book-cover-wrap small">
                                <img src="{{ $book->cover_image_url }}" alt="{{ $book->title }}" class="dashboard-book-cover">
                            </div>
                            <div class="dashboard-book-body">
                                <div class="dashboard-book-title">{{ $book->title }}</div>
                                <div class="dashboard-book-author">{{ $book->author }}</div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="dashboard-panel p-4 h-100">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h4 class="mb-0">Pesanan Terbaru</h4>
                            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-dark btn-sm">Orders</a>
                        </div>
                        <div class="d-grid gap-3">
                            @forelse($latestOrders as $order)
                                <div class="dashboard-mini-card">
                                    <div class="fw-semibold">{{ $order->order_number }}</div>
                                    <div class="small text-secondary">{{ $order->user->name }} � Rp {{ number_format($order->grand_total, 0, ',', '.') }}</div>
                                </div>
                            @empty
                                <div class="empty-state">Belum ada pesanan.</div>
                            @endforelse
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="dashboard-panel p-4 h-100">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h4 class="mb-0">Pesan Masuk</h4>
                            <a href="{{ route('admin.messages.index') }}" class="btn btn-outline-dark btn-sm">Inbox</a>
                        </div>
                        <div class="d-grid gap-3">
                            @forelse($latestMessages as $message)
                                <div class="dashboard-mini-card">
                                    <div class="fw-semibold">{{ $message->subject }}</div>
                                    <div class="small text-secondary">{{ $message->name }} � {{ \Illuminate\Support\Str::limit($message->message, 70) }}</div>
                                </div>
                            @empty
                                <div class="empty-state">Belum ada pesan.</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3">
            @if($highlightBook)
                <div class="dashboard-highlight-panel p-4 p-lg-4 h-100">
                    <div class="dashboard-highlight-cover-wrap mb-4">
                        <img src="{{ $highlightBook->cover_image_url }}" alt="{{ $highlightBook->title }}" class="dashboard-highlight-cover">
                    </div>
                    <div class="text-center mb-4">
                        <h4 class="text-white mb-1">{{ $highlightBook->title }}</h4>
                        <div class="text-white-50">{{ $highlightBook->author }}</div>
                    </div>
                    <div class="d-flex justify-content-center gap-2 mb-4">
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-half text-warning"></i>
                        <span class="text-white-50 small">4.8</span>
                    </div>
                    <div class="row text-center text-white mb-4 g-3">
                        <div class="col-4"><div class="fw-bold">{{ $highlightBook->stock }}</div><div class="small text-white-50">Stock</div></div>
                        <div class="col-4"><div class="fw-bold">{{ $summary['orders'] }}</div><div class="small text-white-50">Orders</div></div>
                        <div class="col-4"><div class="fw-bold">{{ $summary['users'] }}</div><div class="small text-white-50">Users</div></div>
                    </div>
                    <p class="small text-white-50 mb-4">{{ \Illuminate\Support\Str::limit($highlightBook->synopsis, 180) }}</p>
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.books.index') }}#edit-book-{{ $highlightBook->id }}" class="btn btn-primary dashboard-read-btn">Read Now</a>
                        <a href="{{ route('admin.books.index') }}" class="btn btn-outline-light btn-sm">Manage Library</a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

