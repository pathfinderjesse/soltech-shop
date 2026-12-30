<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    // List all categories with book counts
    function index() {
        $categories = Category::withCount('books')->orderBy('name')->get();

        return view('categories.index', compact('categories'));
    }

    // Show create category form
    function create() {
        return view('categories.create');
    }

    // Show a single category and its books
    function show(string $slug) {
        $category = Category::where('slug', $slug)->firstOrFail();
        $category->load(['books.publisher']);

        return view('categories.show', compact('category'));
    }

    // Validate and store a new category
    function store(Request $request) {
        $data = $request->validate([
            'name'        => 'required|string|max:100',
            'description' => 'nullable|string',
        ]);

        $data['slug'] = $this->generateUniqueSlug($data['name']);

        Category::create($data);

        return redirect()->route('categories.index')->with('message', 'Category has been added successfully.');
    }

    // Show edit category form
    function edit(string $slug) {
        $category = Category::where('slug', $slug)->firstOrFail();

        return view('categories.edit', compact('category'));
    }

    // Validate and update an existing category
    function update(string $slug, Request $request) {
        $category = Category::where('slug', $slug)->firstOrFail();

        $data = $request->validate([
            'name'        => 'required|string|max:100',
            'description' => 'nullable|string',
        ]);

        if ($data['name'] !== $category->name) {
            $data['slug'] = $this->generateUniqueSlug($data['name'], $category->id);
        }

        $category->update($data);

        return redirect()->route('categories.index')->with('message', 'Category has been updated successfully.');
    }

    // Delete a category (cascades to its books via DB foreign key)
    function destroy(string $slug) {
        $category = Category::where('slug', $slug)->firstOrFail();
        $name = $category->name;
        $category->delete();

        return redirect()->route('categories.index')->with('message', '"' . $name . '" has been deleted successfully.');
    }

    // Generate a unique slug within the 120-character column limit
    private function generateUniqueSlug(string $name, $ignoreId = null) {
        $baseSlug = rtrim(substr(Str::slug($name), 0, 110), '-');
        if ($baseSlug === '') {
            $baseSlug = 'category';
        }

        $slug = $baseSlug;
        $counter = 2;

        while (
            Category::where('slug', $slug)
                ->when($ignoreId, function ($query) use ($ignoreId) {
                    $query->where('id', '!=', $ignoreId);
                })
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}