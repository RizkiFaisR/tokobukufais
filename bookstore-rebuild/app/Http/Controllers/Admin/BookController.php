<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BookController extends Controller
{
    /**
     * Show the book list for admin CRUD operations.
     */
    public function index(): View
    {
        return view('admin.books.index', [
            'books' => Book::with('category')->latest()->paginate($this->perPage),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    /**
     * Store a new book record.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedBook($request);
        $validated['slug'] = Str::slug($validated['title']) . '-' . Str::lower(Str::random(5));
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['cover_url'] = $this->resolveCoverPath($request);

        Book::create($validated);

        return back()->with('success', 'Data buku berhasil ditambahkan.');
    }

    /**
     * Update an existing book record.
     */
    public function update(Request $request, Book $book): RedirectResponse
    {
        $validated = $this->validatedBook($request, $book);
        $validated['slug'] = Str::slug($validated['title']) . '-' . $book->id;
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['cover_url'] = $this->resolveCoverPath($request, $book);

        $book->update($validated);

        return back()->with('success', 'Data buku berhasil diperbarui.');
    }

    /**
     * Delete a book record.
     */
    public function destroy(Book $book): RedirectResponse
    {
        $this->deleteLocalCover($book->cover_url);
        $book->delete();

        return back()->with('success', 'Data buku berhasil dihapus.');
    }

    /**
     * Centralize validation rules so create and update stay consistent.
     */
    protected function validatedBook(Request $request, ?Book $book = null): array
    {
        return $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'publisher' => ['nullable', 'string', 'max:255'],
            'publish_year' => ['nullable', 'integer', 'min:1900', 'max:' . now()->year],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'cover_source' => ['required', Rule::in(['upload', 'url'])],
            'cover_url' => ['nullable', 'url', 'max:500', Rule::requiredIf($request->input('cover_source') === 'url')],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096', Rule::requiredIf($request->input('cover_source') === 'upload' && ! $book)],
            'synopsis' => ['nullable', 'string', 'max:3000'],
        ]);
    }

    /**
     * Decide whether the cover should come from an uploaded file or an external URL.
     */
    protected function resolveCoverPath(Request $request, ?Book $book = null): ?string
    {
        if ($request->input('cover_source') === 'upload') {
            if ($request->file('cover_image') instanceof UploadedFile) {
                $this->deleteLocalCover($book?->cover_url);

                return $request->file('cover_image')->store('books', 'public');
            }

            return $book?->cover_url;
        }

        $this->deleteLocalCover($book?->cover_url);

        return $request->string('cover_url')->toString();
    }

    /**
     * Prevent old uploaded covers from piling up in storage.
     */
    protected function deleteLocalCover(?string $path): void
    {
        if ($path && ! Str::startsWith($path, ['http://', 'https://']) && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
