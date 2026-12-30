<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

use App\Models\Category;
use App\Models\Publisher;

class BookController extends Controller
{
    // Display paginated books with search, category, publisher, stock filters and safe sorting
    function index(Request $request) {
        $categories = Category::orderBy('name')->get();
        $publishers = Publisher::orderBy('name')->get();

        // Store-wide KPIs (calculated across all records, not just the current page)
        $totalTitles = Book::count();
        $totalUnits  = Book::sum('stock');
        $lowStock    = Book::whereBetween('stock', [1, 5])->count();
        $outOfStock  = Book::where('stock', 0)->count();

        $query = Book::with(['category', 'publisher']);

        // Grouped search keeps SQL precedence intact alongside category/publisher filters
        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                  ->orWhere('author', 'like', '%' . $search . '%')
                  ->orWhere('isbn', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->input('category_id'));
        }

        if ($request->filled('publisher_id')) {
            $query->where('publisher_id', $request->input('publisher_id'));
        }

        // Stock status filter
        $stockFilter = $request->input('stock');
        if ($stockFilter === 'in') {
            $query->where('stock', '>', 5);
        } elseif ($stockFilter === 'low') {
            $query->whereBetween('stock', [1, 5]);
        } elseif ($stockFilter === 'out') {
            $query->where('stock', '=', 0);
        }

        // Whitelisted sort options (prevents arbitrary column injection in orderBy)
        $sort = $request->input('sort', 'title_asc');
        match ($sort) {
            'title_desc' => $query->orderBy('title', 'desc'),
            'price_asc'  => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'stock_asc'  => $query->orderBy('stock', 'asc'),
            'newest'     => $query->orderBy('created_at', 'desc'),
            default      => $query->orderBy('title', 'asc'),
        };

        $books = $query->paginate(8)->appends($request->query());

        $hasFilters = $request->filled('search')
            || $request->filled('category_id')
            || $request->filled('publisher_id')
            || $request->filled('stock')
            || ($sort !== 'title_asc');

        return view('books.index', compact(
            'books', 'categories', 'publishers',
            'totalTitles', 'totalUnits', 'lowStock', 'outOfStock',
            'sort', 'hasFilters'
        ));
    }

    // Return the books create view with category and publisher options
    function create() {
        $categories = Category::orderBy('name')->get();
        $publishers = Publisher::orderBy('name')->get();

        return view('books.create', compact('categories', 'publishers'));
    }

    // Display a single book by its unique slug (404 if not found)
    function show(string $slug) {
        $book = Book::with(['category', 'publisher'])->where('slug', $slug)->firstOrFail();

        return view('books.show', compact('book'));
    }

    // Validate and store a new book record (with optional cover image)
    function store(Request $request) {
        $data = $request->validate([
            'title'          => 'required|string|max:255',
            'author'         => 'required|string|max:255',
            'isbn'           => 'nullable|string|max:20|unique:books,isbn',
            'price'          => 'required|numeric|min:0|max:999999.99',
            'stock'          => 'required|integer|min:0',
            'published_year' => 'nullable|integer|min:1450|max:' . (date('Y') + 1),
            'description'    => 'required|string',
            'cover_image'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'category_id'    => 'required|exists:categories,id',
            'publisher_id'   => 'required|exists:publishers,id',
        ]);

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('covers', 'public');
        } else {
            unset($data['cover_image']);
        }

        $data['slug'] = $this->generateUniqueSlug($data['title']);

        Book::create($data);

        return redirect()->route('books.index')->with('message', 'Book has been added successfully.');
    }

    // Generate a unique SEO-friendly slug (appends -2, -3, etc. on collision)
    private function generateUniqueSlug(string $title, $ignoreId = null) {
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
    function edit(string $slug) {
        $book = Book::where('slug', $slug)->firstOrFail();
        $categories = Category::orderBy('name')->get();
        $publishers = Publisher::orderBy('name')->get();

        return view('books.edit', compact('book', 'categories', 'publishers'));
    }

    // Validate and update an existing book record (handles replacing or removing cover)
    function update(string $slug, Request $request) {
        $book = Book::where('slug', $slug)->firstOrFail();

        $data = $request->validate([
            'title'          => 'required|string|max:255',
            'author'         => 'required|string|max:255',
            'isbn'           => 'nullable|string|max:20|unique:books,isbn,' . $book->id,
            'price'          => 'required|numeric|min:0|max:999999.99',
            'stock'          => 'required|integer|min:0',
            'published_year' => 'nullable|integer|min:1450|max:' . (date('Y') + 1),
            'description'    => 'required|string',
            'cover_image'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'remove_cover'   => 'nullable|boolean',
            'category_id'    => 'required|exists:categories,id',
            'publisher_id'   => 'required|exists:publishers,id',
        ]);

        unset($data['remove_cover']);

        if ($request->hasFile('cover_image')) {
            if ($book->cover_image) {
                Storage::disk('public')->delete($book->cover_image);
            }
            $data['cover_image'] = $request->file('cover_image')->store('covers', 'public');
        } elseif ($request->boolean('remove_cover') && $book->cover_image) {
            Storage::disk('public')->delete($book->cover_image);
            $data['cover_image'] = null;
        } else {
            unset($data['cover_image']);
        }

        // Regenerate unique slug only if the title changed
        if ($data['title'] !== $book->title) {
            $data['slug'] = $this->generateUniqueSlug($data['title'], $book->id);
        }

        $book->update($data);

        return redirect()->route('books.index')->with('message', 'Book has been updated successfully.');
    }

    // Delete an existing book record and clean up any uploaded cover image
    function destroy(string $slug) {
        $book = Book::where('slug', $slug)->firstOrFail();
        $title = $book->title;

        if ($book->cover_image) {
            Storage::disk('public')->delete($book->cover_image);
        }

        $book->delete();

        return redirect()->route('books.index')->with('message', '"' . $title . '" has been deleted successfully.');
    }

    // Quickly adjust stock level by +1 or -1 from the book details page
    function updateStock($slug, Request $request) {
        $book = Book::where('slug', $slug)->firstOrFail();

        $validated = $request->validate([
            'action' => 'required|in:increment,decrement',
        ]);

        if ($validated['action'] === 'increment') {
            $book->increment('stock');
            return redirect()->back()->with('message', 'Added 1 unit to "' . $book->title . '". Stock is now ' . $book->stock . '.');
        }

        if ($book->stock <= 0) {
            return redirect()->back()->with('error', '"' . $book->title . '" is already out of stock.');
        }

        $book->decrement('stock');
        return redirect()->back()->with('message', 'Recorded 1 sale of "' . $book->title . '". Stock is now ' . $book->stock . '.');
    }
}