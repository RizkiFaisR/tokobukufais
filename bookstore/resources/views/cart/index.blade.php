@extends('layouts.app')

@section('content')
@include('partials.page-header', [
    'eyebrow' => 'Keranjang',
    'title' => 'Daftar Buku Pilihan Anda',
    'description' => 'Atur jumlah buku sebelum melanjutkan ke checkout.',
    'actions' => $items->isNotEmpty() ? view('partials.checkout-button') : null,
])

@if($items->isEmpty())
    <div class="empty-state">Keranjang masih kosong. Yuk pilih buku dulu.</div>
@else
    <div class="row g-4">
        <div class="col-lg-8">
            @foreach($items as $item)
                <div class="soft-card p-4 mb-3">
                    <div class="row align-items-center g-3">
                        <div class="col-md-2">
                            <img src="{{ $item->book->cover_image_url }}" class="img-fluid rounded-4" alt="{{ $item->book->title }}">
                        </div>
                        <div class="col-md-4">
                            <h5 class="mb-1">{{ $item->book->title }}</h5>
                            <div class="text-secondary small">{{ $item->book->author }}</div>
                        </div>
                        <div class="col-md-3">
                            <form method="POST" action="{{ route('cart.update', $item) }}" class="d-flex gap-2">
                                @csrf
                                @method('PATCH')
                                <input type="number" min="1" max="{{ $item->book->stock }}" name="quantity" value="{{ $item->quantity }}" class="form-control">
                                <button class="btn btn-outline-dark">Update</button>
                            </form>
                        </div>
                        <div class="col-md-2 text-md-end">
                            <div class="price-tag">Rp {{ number_format($item->quantity * $item->book->price, 0, ',', '.') }}</div>
                        </div>
                        <div class="col-md-1 text-md-end">
                            <form method="POST" action="{{ route('cart.destroy', $item) }}">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-outline-danger btn-sm">X</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="col-lg-4">
            <div class="checkout-summary p-4 sticky-top" style="top: 110px;">
                <h4 class="mb-3">Ringkasan Belanja</h4>
                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                    <span class="text-secondary">Total</span>
                    <span class="price-tag">Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>
                <a href="{{ route('checkout.index') }}" class="btn btn-success w-100 mt-4">Checkout Sekarang</a>
            </div>
        </div>
    </div>
@endif
@endsection

