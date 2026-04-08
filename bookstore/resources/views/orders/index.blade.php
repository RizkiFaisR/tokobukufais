@extends('layouts.app')

@section('content')
@include('partials.page-header', [
    'eyebrow' => 'Riwayat',
    'title' => 'Pesanan Saya',
    'description' => 'Pantau status order dan pembayaran untuk setiap transaksi.',
])

<div class="row g-4">
    @forelse($orders as $order)
        <div class="col-12">
            <div class="soft-card p-4 p-lg-5">
                <div class="d-flex flex-column flex-lg-row justify-content-between gap-3 mb-4">
                    <div>
                        <h4 class="mb-1">{{ $order->order_number }}</h4>
                        <div class="text-secondary small">{{ $order->created_at->format('d M Y H:i') }}</div>
                        <div class="mt-3 d-flex flex-wrap gap-2">
                            <span class="status-pill">Order: {{ $order->order_status }}</span>
                            <span class="status-pill">Payment: {{ $order->payment_status }}</span>
                        </div>
                    </div>
                    <div class="text-lg-end">
                        <div class="price-tag">Rp {{ number_format($order->grand_total, 0, ',', '.') }}</div>
                        <div class="small text-secondary">{{ $order->items->count() }} item</div>
                    </div>
                </div>
                <div class="row g-3">
                    @foreach($order->items as $item)
                        <div class="col-md-6">
                            <div class="catalog-toolbar p-3 h-100">
                                <div class="fw-semibold">{{ $item->book_title }}</div>
                                <div class="small text-secondary">{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="empty-state">Belum ada pesanan.</div></div>
    @endforelse
</div>

<div class="mt-4">{{ $orders->links() }}</div>
@endsection
