<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/books', function () {
    return view('books.index');
})->name('books.index');

Route::get('/books/create', function () {
    return view('books.create');
})->name('books.create');

Route::get('/books/{slug}', function ($slug) {
    return view('books.show', compact('slug'));
})->name('books.show');

Route::get('/books/{slug}/edit', function ($slug) {
    return view('books.edit', compact('slug'));
})->name('books.edit');