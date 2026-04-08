@extends('layouts.app')

@section('content')
<div class="row g-4">
    <div class="col-lg-7">
        <div class="soft-card p-4 p-lg-5">
            <div class="pill mb-3">Payment at Delivery</div>
            <h1 class="brand-display mb-2">Form Checkout</h1>
            <p class="text-secondary mb-4">Pastikan nama penerima dan alamat pengiriman sudah benar sebelum memproses pesanan.</p>
            <form method="POST" action="{{ route('checkout.store') }}" class="row g-3">
                @csrf
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Nama Penerima</label>
                    <input type="text" name="recipient_name" value="{{ old('recipient_name', $user->name) }}" class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Nomor HP</label>
                    <input type="text" name="recipient_phone" value="{{ old('recipient_phone', $user->phone) }}" class="form-control">
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Alamat Pengiriman</label>
                    <textarea name="delivery_address" rows="4" class="form-control">{{ old('delivery_address', $user->address) }}</textarea>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Catatan</label>
                    <textarea name="notes" rows="3" class="form-control">{{ old('notes') }}</textarea>
                </div>
                <div class="col-12 d-grid d-sm-flex justify-content-sm-end">
                    <button class="btn btn-success">Konfirmasi Pesanan</button>
                </div>
            </form>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="checkout-summary p-4 p-lg-5 h-100">
            <h4 class="mb-3">Ringkasan Pesanan</h4>
            @foreach($items as $item)
                <div class="d-flex justify-content-between py-3 border-bottom gap-3">
                    <div>
                        <div class="fw-semibold">{{ $item->book->title }}</div>
                        <div class="small text-secondary">{{ $item->quantity }} x Rp {{ number_format($item->book->price, 0, ',', '.') }}</div>
                    </div>
                    <strong>Rp {{ number_format($item->quantity * $item->book->price, 0, ',', '.') }}</strong>
                </div>
            @endforeach
            <div class="d-flex justify-content-between align-items-center mt-4">
                <span>Total Bayar</span>
                <span class="price-tag">Rp {{ number_format($total, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>
</div>
@endsection
