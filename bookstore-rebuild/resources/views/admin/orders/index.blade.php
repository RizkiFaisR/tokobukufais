@extends('layouts.app')

@section('content')
<div class="card soft-card">
    <div class="card-body p-4">
        <h4 class="mb-3">List Pesanan Buku</h4>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead><tr><th>No Order</th><th>User</th><th>Total</th><th>Order</th><th>Payment</th><th></th></tr></thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td>{{ $order->order_number }}</td>
                            <td>{{ $order->user->name }}</td>
                            <td>Rp {{ number_format($order->grand_total, 0, ',', '.') }}</td>
                            <td>{{ $order->order_status }}</td>
                            <td>{{ $order->payment_status }}</td>
                            <td><a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-dark">Detail</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-secondary">Belum ada pesanan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div>{{ $orders->links() }}</div>
    </div>
</div>
@endsection
