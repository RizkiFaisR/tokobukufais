<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Contact;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StoreController extends Controller
{
    /**
     * Render the landing page for guests and redirect signed-in users to their dashboard.
     */
    public function home(): View|RedirectResponse
    {
        if (auth()->check()) {
            return auth()->user()->isAdmin()
                ? redirect()->route('admin.dashboard')
                : redirect()->route('dashboard');
        }

        return view('store.home', [
            'featuredBooks' => Book::with('category')->latest()->take(6)->get(),
            'categories' => Category::withCount('books')->orderBy('name')->get(),
            'stats' => [
                'books' => Book::count(),
                'categories' => Category::count(),
                'orders' => \App\Models\Order::count(),
            ],
        ]);
    }

    /**
     * Show the signed-in reader dashboard inspired by the bookshelf layout reference.
     */
    public function dashboard(): View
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

        return view('store.dashboard', [
            'recommendedBooks' => $recommendedBooks,
            'categoryBooks' => $categoryBooks,
            'categories' => Category::withCount('books')->orderBy('name')->get(),
            'highlightBook' => $highlightBook,
            'summary' => [
                'orders' => auth()->user()->orders()->count(),
                'cart' => auth()->user()->cartItems()->count(),
                'books' => Book::count(),
            ],
        ]);
    }

    /**
     * Show the public catalog with simple keyword and category filters.
     */
    public function books(Request $request): View
    {
        $query = Book::with('category')->latest();

        if ($request->filled('search')) {
            $search = $request->string('search');
            $query->where(function ($builder) use ($search): void {
                $builder
                    ->where('title', 'like', '%' . $search . '%')
                    ->orWhere('author', 'like', '%' . $search . '%')
                    ->orWhere('publisher', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('category')) {
            $query->whereHas('category', function ($builder) use ($request): void {
                $builder->where('slug', $request->string('category'));
            });
        }

        return view('store.books', [
            'books' => $query->paginate($this->perPage)->withQueryString(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    /**
     * Show one book with richer details.
     */
    public function show(Book $book): View
    {
        return view('store.show', [
            'book' => $book->load('category'),
            'relatedBooks' => Book::with('category')
                ->where('category_id', $book->category_id)
                ->whereKeyNot($book->id)
                ->latest()
                ->take(4)
                ->get(),
        ]);
    }

    /**
     * Render the About Us page required by the task brief.
     */
    public function about(): View
    {
        return view('store.about');
    }

    /**
     * Render the contact form page.
     */
    public function contact(): View
    {
        return view('store.contact');
    }

    /**
     * Persist a user contact message for admin review.
     */
    public function sendContact(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        $validated['user_id'] = $request->user()?->id;

        Contact::create($validated);

        return back()->with('success', 'Pesan berhasil dikirim ke admin.');
    }
}
