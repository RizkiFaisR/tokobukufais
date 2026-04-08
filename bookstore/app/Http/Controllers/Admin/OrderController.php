<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * List orders from all users for monitoring and status updates.
     */
    public function index(): View
    {
        return view('admin.orders.index', [
            'orders' => Order::with('user')->latest()->paginate($this->perPage),
        ]);
    }

    /**
     * Show order detail with all purchased items.
     */
    public function show(Order $order): View
    {
        return view('admin.orders.show', [
            'order' => $order->load('user', 'items.book'),
        ]);
    }

    /**
     * Update order and payment status after admin review.
     */
    public function update(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'order_status' => ['required', 'in:new,processing,shipped,completed,cancelled'],
            'payment_status' => ['required', 'in:pending,paid,failed'],
        ]);

        $order->update($validated);

        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }
}
