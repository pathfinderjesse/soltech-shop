<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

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

    // Return the books create view
    function create() {
        return view('books.create');
    }

    function show($slug) {
        return view('books.show', compact('slug'));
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