<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

use Illuminate\Support\Str;

use App\Models\Category;
use App\Models\Publisher;

class BookController extends Controller
{
    // Display all books with related category and publisher
    function index() {
        $books = Book::with(['category', 'publisher'])->orderBy('title')->get();

        $totalTitles = $books->count();
        $totalUnits  = $books->sum('stock');
        $lowStock    = $books->whereBetween('stock', [1, 5])->count();
        $outOfStock  = $books->where('stock', 0)->count();

        return view('books.index', compact('books', 'totalTitles', 'totalUnits', 'lowStock', 'outOfStock'));
    }

    // Return the books create view with category and publisher options
    function create() {
        $categories = Category::orderBy('name')->get();
        $publishers = Publisher::orderBy('name')->get();

        return view('books.create', compact('categories', 'publishers'));
    }

    // Display a single book by its unique slug (404 if not found)
    function show($slug) {
        $book = Book::with(['category', 'publisher'])->where('slug', $slug)->firstOrFail();

        return view('books.show', compact('book'));
    }

    // Validate and store a new book record
    function store(Request $request) {
        $data = $request->validate([
            'title'          => 'required|string|max:255',
            'author'         => 'required|string|max:255',
            'isbn'           => 'nullable|string|max:20|unique:books,isbn',
            'price'          => 'required|numeric|min:0|max:999999.99',
            'stock'          => 'required|integer|min:0',
            'published_year' => 'nullable|integer|min:1450|max:' . (date('Y') + 1),
            'description'    => 'required|string',
            'category_id'    => 'required|exists:categories,id',
            'publisher_id'   => 'required|exists:publishers,id',
        ]);

        $data['slug'] = $this->generateUniqueSlug($data['title']);

        Book::create($data);

        return redirect()->route('books.index')->with('message', 'Book has been added successfully.');
    }

    // Generate a unique SEO-friendly slug (appends -2, -3, etc. on collision)
    private function generateUniqueSlug($title, $ignoreId = null) {
        $baseSlug = Str::slug($title);
        if ($baseSlug === '') {
            $baseSlug = 'book';
        }

        $slug = $baseSlug;
        $counter = 2;

        while (
            Book::where('slug', $slug)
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

    // Display the edit form for an existing book
    function edit($slug) {
        $book = Book::where('slug', $slug)->firstOrFail();
        $categories = Category::orderBy('name')->get();
        $publishers = Publisher::orderBy('name')->get();

        return view('books.edit', compact('book', 'categories', 'publishers'));
    }

    // Validate and update an existing book record
    function update($slug, Request $request) {
        $book = Book::where('slug', $slug)->firstOrFail();

        $data = $request->validate([
            'title'          => 'required|string|max:255',
            'author'         => 'required|string|max:255',
            'isbn'           => 'nullable|string|max:20|unique:books,isbn,' . $book->id,
            'price'          => 'required|numeric|min:0|max:999999.99',
            'stock'          => 'required|integer|min:0',
            'published_year' => 'nullable|integer|min:1450|max:' . (date('Y') + 1),
            'description'    => 'required|string',
            'category_id'    => 'required|exists:categories,id',
            'publisher_id'   => 'required|exists:publishers,id',
        ]);

        // Regenerate unique slug only if the title changed
        if ($data['title'] !== $book->title) {
            $data['slug'] = $this->generateUniqueSlug($data['title'], $book->id);
        }

        $book->update($data);

        return redirect()->route('books.index')->with('message', 'Book has been updated successfully.');
    }

    // Delete an existing book record
    function destroy($slug) {
        $book = Book::where('slug', $slug)->firstOrFail();
        $title = $book->title;
        $book->delete();

        return redirect()->route('books.index')->with('message', '"' . $title . '" has been deleted successfully.');
    }
}