<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BookController extends Controller
{
    // Return the books index view
    function index() {
        return view('books.index');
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
