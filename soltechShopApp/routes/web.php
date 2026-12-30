<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PublisherController;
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
// })->name('home');

Route::get('/', function () {
    return redirect()->route('books.index');
})->name('home');

// Book routes (static /create before dynamic /{slug})
Route::get('/books', [BookController::class, 'index'])->name('books.index');
Route::get('/books/create', [BookController::class, 'create'])->name('books.create');
Route::get('/books/{slug}', [BookController::class, 'show'])->name('books.show');
Route::post('/books', [BookController::class, 'store'])->name('books.store');
Route::get('/books/{slug}/edit', [BookController::class, 'edit'])->name('books.edit');
Route::put('/books/{slug}', [BookController::class, 'update'])->name('books.update');
Route::delete('/books/{slug}', [BookController::class, 'destroy'])->name('books.destroy');

// Category routes
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
Route::get('/categories/{slug}', [CategoryController::class, 'show'])->name('categories.show');
Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
Route::get('/categories/{slug}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
Route::put('/categories/{slug}', [CategoryController::class, 'update'])->name('categories.update');
Route::delete('/categories/{slug}', [CategoryController::class, 'destroy'])->name('categories.destroy');

// Publisher routes
Route::get('/publishers', [PublisherController::class, 'index'])->name('publishers.index');
Route::get('/publishers/create', [PublisherController::class, 'create'])->name('publishers.create');
Route::get('/publishers/{slug}', [PublisherController::class, 'show'])->name('publishers.show');
Route::post('/publishers', [PublisherController::class, 'store'])->name('publishers.store');
Route::get('/publishers/{slug}/edit', [PublisherController::class, 'edit'])->name('publishers.edit');
Route::put('/publishers/{slug}', [PublisherController::class, 'update'])->name('publishers.update');
Route::delete('/publishers/{slug}', [PublisherController::class, 'destroy'])->name('publishers.destroy');

Route::patch('/books/{slug}/stock', [BookController::class, 'updateStock'])->name('books.stock');