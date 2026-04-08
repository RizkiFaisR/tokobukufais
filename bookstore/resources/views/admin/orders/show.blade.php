@extends('layouts.app')

@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card soft-card">
            <div class="card-body p-4">
                <h4>{{ $order->order_number }}</h4>
                <p class="text-secondary mb-4">{{ $order->user->name }} • {{ $order->user->email }}</p>
                <div class="row g-3 mb-4">
                    @foreach($order->items as $item)
                        <div class="col-md-6">
                            <div class="border rounded-3 p-3 h-100">
                                <div class="fw-semibold">{{ $item->book_title }}</div>
                                <div class="small text-secondary">{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</div>
                                <div class="small mt-2">Subtotal: Rp {{ number_format($item->subtotal, 0, ',', '.') }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="fw-bold">Total: Rp {{ number_format($order->grand_total, 0, ',', '.') }}</div>
                <div class="mt-3 small text-secondary">Alamat: {{ $order->delivery_address }}</div>
                <div class="small text-secondary">Catatan: {{ $order->notes ?: '-' }}</div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card soft-card">
            <div class="card-body p-4">
                <h5>Update Status</h5>
                <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="row g-3 mt-1">
                    @csrf
                    @method('PATCH')
                    <div class="col-12">
                        <label class="form-label">Order Status</label>
                        <select name="order_status" class="form-select">
                            @foreach(['new','processing','shipped','completed','cancelled'] as $status)
                                <option value="{{ $status }}" @selected($order->order_status === $status)>{{ $status }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Payment Status</label>
                        <select name="payment_status" class="form-select">
                            @foreach(['pending','paid','failed'] as $status)
                                <option value="{{ $status }}" @selected($order->payment_status === $status)>{{ $status }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 d-grid">
                        <button class="btn btn-success">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
