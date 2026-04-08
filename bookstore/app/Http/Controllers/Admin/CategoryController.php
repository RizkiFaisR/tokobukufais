<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CategoryController extends Controller
{
    /**
     * List all categories for admin management.
     */
    public function index(): View
    {
        return view('admin.categories.index', [
            'categories' => Category::withCount('books')->latest()->paginate($this->perPage),
        ]);
    }

    /**
     * Store a new category entry.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        Category::create($validated + ['slug' => Str::slug($validated['name']) . '-' . Str::lower(Str::random(4))]);

        return back()->with('success', 'Kategori berhasil ditambahkan.');
    }

    /**
     * Update an existing category.
     */
    public function update(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $category->update($validated + ['slug' => Str::slug($validated['name']) . '-' . $category->id]);

        return back()->with('success', 'Kategori berhasil diperbarui.');
    }

    /**
     * Delete a category after confirming no related books remain.
     */
    public function destroy(Category $category): RedirectResponse
    {
        if ($category->books()->exists()) {
            return back()->withErrors(['category' => 'Kategori masih memiliki buku dan tidak bisa dihapus.']);
        }

        $category->delete();

        return back()->with('success', 'Kategori berhasil dihapus.');
    }
}
