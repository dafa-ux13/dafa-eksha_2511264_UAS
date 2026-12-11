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
    public function index(): View
    {
        $categories = Category::latest()->get();

        if (view()->exists('admin.categories.index')) {
            return view('admin.categories.index', compact('categories'));
        }

        return view('admin.categories', compact('categories'));
    }

    public function create(): View
    {
        if (view()->exists('admin.categories.create')) {
            return view('admin.categories.create');
        }

        return view('admin.categories');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        Category::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']) . '-' . Str::lower(Str::random(4)),
            'description' => $validated['description'] ?? null,
        ]);

        return back()->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function show(Category $category): View
    {
        if (view()->exists('admin.categories.show')) {
            return view('admin.categories.show', compact('category'));
        }

        return view('admin.categories', compact('category'));
    }

    public function edit(Category $category): View
    {
        if (view()->exists('admin.categories.edit')) {
            return view('admin.categories.edit', compact('category'));
        }

        return view('admin.categories', compact('category'));
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $category->update([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']) . '-' . $category->id,
            'description' => $validated['description'] ?? null,
        ]);

        return back()->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        $category->delete();

        return back()->with('success', 'Kategori berhasil dihapus.');
    }
}