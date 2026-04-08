<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Show the checkout form using the current cart.
     */
    public function checkout(Request $request): View|RedirectResponse
    {
        $items = $request->user()->cartItems()->with('book')->get();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->withErrors(['cart' => 'Keranjang masih kosong.']);
        }

        $total = $items->sum(fn (CartItem $item): float => $item->quantity * (float) $item->book->price);

        return view('orders.checkout', [
            'items' => $items,
            'total' => $total,
            'user' => $request->user(),
        ]);
    }

    /**
     * Create an order, copy all cart lines, and reduce stock safely.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'recipient_name' => ['required', 'string', 'max:255'],
            'recipient_phone' => ['required', 'string', 'max:30'],
            'delivery_address' => ['required', 'string', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $items = $request->user()->cartItems()->with('book')->get();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->withErrors(['cart' => 'Keranjang masih kosong.']);
        }

        DB::transaction(function () use ($items, $request, $validated): void {
            $total = 0;

            $order = Order::create([
                'order_number' => 'ORD-' . now()->format('YmdHis') . '-' . $request->user()->id . '-' . Str::upper(Str::random(4)),
                'user_id' => $request->user()->id,
                'grand_total' => 0,
                'payment_method' => 'payment_at_delivery',
                'payment_status' => 'pending',
                'order_status' => 'processing',
                'delivery_address' => $validated['delivery_address'],
                'recipient_name' => $validated['recipient_name'],
                'recipient_phone' => $validated['recipient_phone'],
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($items as $item) {
                $book = $item->book()->lockForUpdate()->first();

                if (! $book || $item->quantity > $book->stock) {
                    abort(422, 'Stok buku tidak mencukupi untuk checkout.');
                }

                $subtotal = $item->quantity * (float) $book->price;
                $total += $subtotal;

                $order->items()->create([
                    'book_id' => $book->id,
                    'book_title' => $book->title,
                    'price' => $book->price,
                    'quantity' => $item->quantity,
                    'subtotal' => $subtotal,
                ]);

                $book->decrement('stock', $item->quantity);
            }

            $order->update(['grand_total' => $total]);
            $request->user()->cartItems()->delete();
        });

        return redirect()->route('orders.index')->with('success', 'Checkout berhasil. Pesanan Anda sedang diproses admin.');
    }

    /**
     * Show buyer order history.
     */
    public function index(Request $request): View
    {
        return view('orders.index', [
            'orders' => $request->user()->orders()->with('items')->latest()->paginate($this->perPage),
        ]);
    }
}
