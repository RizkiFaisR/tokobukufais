<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use App\Models\Contact;
use App\Models\Order;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Summarize the application state for the admin dashboard.
     */
    public function index(): View
    {
        $recommendedBooks = Book::with('category')
            ->orderByDesc('is_featured')
            ->latest()
            ->take(4)
            ->get();

        $categoryBooks = Book::with('category')
            ->latest()
            ->take(5)
            ->get();

        $highlightBook = $recommendedBooks->first() ?? Book::with('category')->latest()->first();

        return view('admin.dashboard', [
            'summary' => [
                'books' => Book::count(),
                'categories' => Category::count(),
                'users' => User::where('role', 'user')->count(),
                'orders' => Order::count(),
                'messages' => Contact::count(),
            ],
            'recommendedBooks' => $recommendedBooks,
            'categoryBooks' => $categoryBooks,
            'categories' => Category::withCount('books')->orderBy('name')->get(),
            'highlightBook' => $highlightBook,
            'latestOrders' => Order::with('user')->latest()->take(3)->get(),
            'latestMessages' => Contact::latest()->take(3)->get(),
        ]);
    }
}
