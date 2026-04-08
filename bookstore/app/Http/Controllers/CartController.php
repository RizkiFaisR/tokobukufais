<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\CartItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    /**
     * Display the logged-in user's cart and totals.
     */
    public function index(Request $request): View
    {
        $items = $request->user()->cartItems()->with('book.category')->latest()->get();

        return view('cart.index', [
            'items' => $items,
            'total' => $items->sum(fn (CartItem $item): float => $item->quantity * (float) $item->book->price),
        ]);
    }

    /**
     * Add a selected book to the cart or increase its quantity.
     */
    public function store(Request $request, Book $book): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $item = CartItem::firstOrNew([
            'user_id' => $request->user()->id,
            'book_id' => $book->id,
        ]);

        $newQuantity = ($item->exists ? $item->quantity : 0) + $validated['quantity'];

        if ($newQuantity > $book->stock) {
            return back()->withErrors(['quantity' => 'Jumlah melebihi stok buku yang tersedia.']);
        }

        $item->quantity = $newQuantity;
        $item->save();

        return back()->with('success', 'Buku ditambahkan ke keranjang.');
    }

    /**
     * Update quantity from the cart page.
     */
    public function update(Request $request, CartItem $cartItem): RedirectResponse
    {
        abort_unless($cartItem->user_id === $request->user()->id, 403);

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        if ($validated['quantity'] > $cartItem->book->stock) {
            return back()->withErrors(['quantity' => 'Jumlah melebihi stok buku yang tersedia.']);
        }

        $cartItem->update($validated);

        return back()->with('success', 'Keranjang berhasil diperbarui.');
    }

    /**
     * Remove one line from the user's cart.
     */
    public function destroy(Request $request, CartItem $cartItem): RedirectResponse
    {
        abort_unless($cartItem->user_id === $request->user()->id, 403);

        $cartItem->delete();

        return back()->with('success', 'Item keranjang berhasil dihapus.');
    }
}
