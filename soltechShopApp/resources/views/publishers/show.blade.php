@extends('layouts.main')

@section('title', $publisher->name)
@section('page-title', $publisher->name)
@section('page-subtitle', 'Publisher profile and published books')

@section('topbar-actions')
  <a href="{{ route('publishers.edit', $publisher->slug) }}" class="btn btn-st-amber btn-sm px-3 py-2">
    <i class="bi bi-pencil me-1"></i> Edit Publisher
  </a>
  <a href="{{ route('publishers.index') }}" class="btn btn-outline-secondary btn-sm rounded-3 px-3 py-2">
    <i class="bi bi-arrow-left me-1"></i> Back
  </a>
@endsection

@section('content')
  <div class="st-card p-4 mb-4">
    <div class="d-flex flex-column flex-md-row align-items-md-start justify-content-between gap-3">
      <div>
        <span class="st-badge st-badge-cat mb-2"><i class="bi bi-link-45deg"></i> /publishers/{{ $publisher->slug }}</span>
        <h2 class="st-serif fw-bold mb-3" style="color: var(--st-emerald-deep);">{{ $publisher->name }}</h2>
        <div class="d-flex flex-wrap gap-4 small">
          <div><i class="bi bi-envelope me-1 text-secondary"></i> {{ $publisher->email }}</div>
          @if ($publisher->website)
            <div>
              <i class="bi bi-globe me-1 text-secondary"></i>
              <a href="{{ $publisher->website }}" target="_blank" rel="noopener noreferrer" style="color: var(--st-emerald);">{{ $publisher->website }}</a>
            </div>
          @endif
          @if ($publisher->address)
            <div><i class="bi bi-geo-alt me-1 text-secondary"></i> {{ $publisher->address }}</div>
          @endif
        </div>
      </div>
      <div class="flex-shrink-0">
        <a href="{{ route('publishers.destroy', $publisher->slug) }}" class="btn btn-outline-danger btn-sm rounded-3 px-3 btn-delete" data-confirm="Delete {{ $publisher->name }}?{{ $publisher->books->count() > 0 ? ' This will also delete ' . $publisher->books->count() . ' associated ' . Str::plural('book', $publisher->books->count()) . '.' : '' }}">
          <i class="bi bi-trash3 me-1"></i> Delete Publisher
        </a>
      </div>
    </div>
  </div>

  <div class="st-card overflow-hidden">
    <div class="st-card-header d-flex align-items-center justify-content-between">
      <h3 class="h5 fw-bold mb-0 st-serif">Books by {{ $publisher->name }}</h3>
      <span class="st-badge st-badge-cat">{{ $publisher->books->count() }} {{ Str::plural('book', $publisher->books->count()) }}</span>
    </div>
    <div class="table-responsive">
      <table class="table st-table mb-0">
        <thead>
          <tr>
            <th>Title</th>
            <th>Author</th>
            <th>Category</th>
            <th class="text-end">Price</th>
            <th class="text-center">Stock</th>
            <th class="text-end">View</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($publisher->books->sortBy('title') as $book)
            <tr>
              <td class="fw-semibold">{{ $book->title }}</td>
              <td>{{ $book->author }}</td>
              <td><span class="st-badge st-badge-cat">{{ $book->category->name }}</span></td>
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
              <td colspan="6" class="text-center py-4 text-secondary">No books are currently assigned to this publisher.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection