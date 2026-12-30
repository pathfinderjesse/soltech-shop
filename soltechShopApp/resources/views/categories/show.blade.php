@extends('layouts.main')

@section('title', $category->name)
@section('page-title', $category->name)
@section('page-subtitle', 'Category details and assigned books')

@section('topbar-actions')
  <a href="{{ route('categories.edit', $category->slug) }}" class="btn btn-st-amber btn-sm px-3 py-2">
    <i class="bi bi-pencil me-1"></i> Edit Category
  </a>
  <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary btn-sm rounded-3 px-3 py-2">
    <i class="bi bi-arrow-left me-1"></i> Back
  </a>
@endsection

@section('content')
  <div class="st-card p-4 mb-4">
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
      <div>
        <span class="st-badge st-badge-cat mb-2"><i class="bi bi-link-45deg"></i> /categories/{{ $category->slug }}</span>
        <h2 class="st-serif fw-bold mb-1" style="color: var(--st-emerald-deep);">{{ $category->name }}</h2>
        <p class="text-secondary mb-0">{{ $category->description ?? 'No description provided for this category.' }}</p>
      </div>
      <div class="flex-shrink-0">
        <a href="{{ route('categories.destroy', $category->slug) }}" class="btn btn-outline-danger btn-sm rounded-3 px-3 btn-delete" data-confirm="Delete {{ $category->name }}?{{ $category->books->count() > 0 ? ' This will also delete ' . $category->books->count() . ' associated ' . Str::plural('book', $category->books->count()) . '.' : '' }}">
          <i class="bi bi-trash3 me-1"></i> Delete Category
        </a>
      </div>
    </div>
  </div>

  <div class="st-card overflow-hidden">
    <div class="st-card-header d-flex align-items-center justify-content-between">
      <h3 class="h5 fw-bold mb-0 st-serif">Books in {{ $category->name }}</h3>
      <span class="st-badge st-badge-cat">{{ $category->books->count() }} {{ Str::plural('book', $category->books->count()) }}</span>
    </div>
    <div class="table-responsive">
      <table class="table st-table mb-0">
        <thead>
          <tr>
            <th>Title</th>
            <th>Author</th>
            <th>Publisher</th>
            <th class="text-end">Price</th>
            <th class="text-center">Stock</th>
            <th class="text-end">View</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($category->books->sortBy('title') as $book)
            <tr>
              <td class="fw-semibold">{{ $book->title }}</td>
              <td>{{ $book->author }}</td>
              <td>{{ $book->publisher->name }}</td>
              <td class="text-end fw-semibold">&euro;{{ number_format((float) $book->price, 2) }}</td>
              <td class="text-center">
                @if ($book->stock <= 0)
                  <span class="st-badge st-badge-out">Out of stock</span>
                @elseif ($book->stock <= 5)
                  <span class="st-badge st-badge-low">{{ $book->stock }} low stock</span>
                @else
                  <span class="st-badge st-badge-in">{{ $book->stock }} in stock</span>
                @endif
              </td>
              <td class="text-end">
                <a href="{{ route('books.show', $book->slug) }}" class="st-action-btn st-action-view" data-bs-toggle="tooltip" title="View Book">
                  <i class="bi bi-eye"></i>
                </a>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="text-center py-4 text-secondary">No books are currently assigned to this category.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection