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

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', function () {
    return 'Welcome to SolTech Shop';
})->name('home');

// Book routes
Route::get('/books', function () {
    return 'All Books List';
})->name('books.index');

Route::get('/books/create', function () {
    return 'Add New Book Form';
})->name('books.create');

Route::get('/books/{slug}', function ($slug) {
    return 'Book Details: ' . $slug;
})->name('books.show');

Route::post('/books', function () {
    return 'Store Book';
})->name('books.store');

Route::get('/books/{slug}/edit', function ($slug) {
    return 'Edit Book: ' . $slug;
})->name('books.edit');

Route::put('/books/{slug}', function ($slug) {
    return 'Update Book: ' . $slug;
})->name('books.update');

Route::delete('/books/{slug}', function ($slug) {
    return 'Delete Book: ' . $slug;
})->name('books.destroy');

// Category routes
Route::get('/categories', function () {
    return 'All Categories List';
})->name('categories.index');

Route::get('/categories/create', function () {
    return 'Add New Category Form';
})->name('categories.create');

Route::get('/categories/{slug}', function ($slug) {
    return 'Category Details: ' . $slug;
})->name('categories.show');

Route::post('/categories', function () {
    return 'Store Category';
})->name('categories.store');

Route::get('/categories/{slug}/edit', function ($slug) {
    return 'Edit Category: ' . $slug;
})->name('categories.edit');

Route::put('/categories/{slug}', function ($slug) {
    return 'Update Category: ' . $slug;
})->name('categories.update');

Route::delete('/categories/{slug}', function ($slug) {
    return 'Delete Category: ' . $slug;
})->name('categories.destroy');

// Publisher routes
Route::get('/publishers', function () {
    return 'All Publishers List';
})->name('publishers.index');

Route::get('/publishers/create', function () {
    return 'Add New Publisher Form';
})->name('publishers.create');

Route::get('/publishers/{slug}', function ($slug) {
    return 'Publisher Details: ' . $slug;
})->name('publishers.show');

Route::post('/publishers', function () {
    return 'Store Publisher';
})->name('publishers.store');

Route::get('/publishers/{slug}/edit', function ($slug) {
    return 'Edit Publisher: ' . $slug;
})->name('publishers.edit');

Route::put('/publishers/{slug}', function ($slug) {
    return 'Update Publisher: ' . $slug;
})->name('publishers.update');

Route::delete('/publishers/{slug}', function ($slug) {
    return 'Delete Publisher: ' . $slug;
})->name('publishers.destroy');