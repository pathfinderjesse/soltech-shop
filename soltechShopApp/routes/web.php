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
});

// Book routes (static /create MUST come before dynamic /{slug})
Route::get('/books', function () {
    return 'All Books List';
});

Route::get('/books/create', function () {
    return 'Add New Book Form';
});

Route::get('/books/{slug}', function ($slug) {
    return 'Book Details: ' . $slug;
});

Route::post('/books', function () {
    return 'Store Book';
});

Route::get('/books/{slug}/edit', function ($slug) {
    return 'Edit Book: ' . $slug;
});

Route::put('/books/{slug}', function ($slug) {
    return 'Update Book: ' . $slug;
});

Route::delete('/books/{slug}', function ($slug) {
    return 'Delete Book: ' . $slug;
});

// Category routes
Route::get('/categories', function () {
    return 'All Categories List';
});

Route::get('/categories/create', function () {
    return 'Add New Category Form';
});

Route::get('/categories/{slug}', function ($slug) {
    return 'Category Details: ' . $slug;
});

Route::post('/categories', function () {
    return 'Store Category';
});

Route::get('/categories/{slug}/edit', function ($slug) {
    return 'Edit Category: ' . $slug;
});

Route::put('/categories/{slug}', function ($slug) {
    return 'Update Category: ' . $slug;
});

Route::delete('/categories/{slug}', function ($slug) {
    return 'Delete Category: ' . $slug;
});

// Publisher routes
Route::get('/publishers', function () {
    return 'All Publishers List';
});

Route::get('/publishers/create', function () {
    return 'Add New Publisher Form';
});

Route::get('/publishers/{slug}', function ($slug) {
    return 'Publisher Details: ' . $slug;
});

Route::post('/publishers', function () {
    return 'Store Publisher';
});

Route::get('/publishers/{slug}/edit', function ($slug) {
    return 'Edit Publisher: ' . $slug;
});

Route::put('/publishers/{slug}', function ($slug) {
    return 'Update Publisher: ' . $slug;
});

Route::delete('/publishers/{slug}', function ($slug) {
    return 'Delete Publisher: ' . $slug;
});
