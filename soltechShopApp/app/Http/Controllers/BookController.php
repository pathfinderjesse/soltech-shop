<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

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

    function store(Request $request) {
        return 'Store Book';
    }

    function edit($slug) {
        return view('books.edit', compact('slug'));
    }

    function update($slug, Request $request) {
        return 'Update Book: ' . $slug;
    }

    function destroy($slug) {
        return 'Delete Book: ' . $slug;
    }
}