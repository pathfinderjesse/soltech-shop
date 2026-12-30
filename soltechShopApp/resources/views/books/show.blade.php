@extends('layouts.main')

@section('title', $book->title)
@section('page-title', $book->title)
@section('page-subtitle', 'by ' . $book->author)

@section('topbar-actions')
  <a href="{{ route('books.edit', $book->slug) }}" class="btn btn-st-amber btn-sm px-3 py-2">
    <i class="bi bi-pencil me-1"></i> Edit Book
  </a>
  <a href="{{ route('books.index') }}" class="btn btn-outline-secondary btn-sm rounded-3 px-3 py-2">
    <i class="bi bi-arrow-left me-1"></i> Back
  </a>
@endsection

@section('content')
  <div class="st-card p-4">
    <div class="row g-4 align-items-start">
      <div class="col-12 col-md-4 col-lg-3 d-flex flex-column align-items-center">
        @if ($book->cover_image)
          <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}" class="st-cover-lg">
        @else
          <div class="st-cover-lg">
            <i class="bi bi-book fs-1 mb-2"></i>
            <span class="small fw-semibold px-3 text-center">No Cover Uploaded</span>
          </div>
        @endif

        <div class="d-flex gap-2 mt-3 w-100" style="max-width: 220px;">
          <form action="{{ route('books.stock', $book->slug) }}" method="POST" class="flex-fill">
            @csrf
            @method('PATCH')
            <input type="hidden" name="action" value="decrement">
            <button type="submit" class="btn btn-outline-danger btn-sm w-100 rounded-3" {{ $book->stock <= 0 ? 'disabled' : '' }}>
              &minus;1 Sold
            </button>
          </form>
          <form action="{{ route('books.stock', $book->slug) }}" method="POST" class="flex-fill">
            @csrf
            @method('PATCH')
            <input type="hidden" name="action" value="increment">
            <button type="submit" class="btn btn-outline-success btn-sm w-100 rounded-3">
              +1 Stock
            </button>
          </form>
        </div>
      </div>

      <div class="col-12 col-md-8 col-lg-9">
        <div class="d-flex flex-wrap gap-2 mb-2">
          <a href="{{ route('categories.show', $book->category->slug) }}" class="st-badge st-badge-cat text-decoration-none">
            <i class="bi bi-tag"></i> {{ $book->category->name }}
          </a>
          <a href="{{ route('publishers.show', $book->publisher->slug) }}" class="st-badge st-badge-cat text-decoration-none">
            <i class="bi bi-building"></i> {{ $book->publisher->name }}
          </a>
        </div>

        <h2 class="st-serif fw-bold mb-1" style="color: var(--st-emerald-deep);">{{ $book->title }}</h2>
        <p class="text-secondary mb-4">Written by <strong class="text-dark">{{ $book->author }}</strong></p>

        <div class="row g-3 mb-4">
          <div class="col-6 col-sm-3">
            <div class="small text-uppercase text-secondary fw-bold">Price</div>
            <div class="fw-bold fs-4" style="color: var(--st-emerald-deep);">&euro;{{ number_format((float) $book->price, 2) }}</div>
          </div>
          <div class="col-6 col-sm-3">
            <div class="small text-uppercase text-secondary fw-bold">Stock Status</div>
            <div class="mt-1">
              @if ($book->stock <= 0)
                <span class="st-badge st-badge-out"><i class="bi bi-x-circle"></i> Out of stock</span>
              @elseif ($book->stock <= 5)
                <span class="st-badge st-badge-low"><i class="bi bi-exclamation-triangle"></i> {{ $book->stock }} low stock</span>
              @else
                <span class="st-badge st-badge-in"><i class="bi bi-check-circle"></i> {{ $book->stock }} in stock</span>
              @endif
            </div>
          </div>
          <div class="col-6 col-sm-3">
            <div class="small text-uppercase text-secondary fw-bold">ISBN</div>
            <div class="fw-semibold mt-1">{{ $book->isbn ?? '—' }}</div>
          </div>
          <div class="col-6 col-sm-3">
            <div class="small text-uppercase text-secondary fw-bold">Published</div>
            <div class="fw-semibold mt-1">{{ $book->published_year ?? '—' }}</div>
          </div>
        </div>

        <h3 class="h6 text-uppercase text-secondary fw-bold mb-2">Synopsis</h3>
        <p class="mb-4" style="line-height: 1.7;">{!! nl2br(e($book->description)) !!}</p>

        <div class="small text-secondary mb-4">
          <span class="me-3"><i class="bi bi-link-45deg"></i> Slug: <code>{{ $book->slug }}</code></span>
          <span><i class="bi bi-clock"></i> Updated {{ $book->updated_at->diffForHumans() }}</span>
        </div>

        <hr class="st-divider my-4">
        <div class="d-flex flex-wrap gap-2">
          <a href="{{ route('books.edit', $book->slug) }}" class="btn btn-st-primary px-4">
            <i class="bi bi-pencil me-1"></i> Edit Book
          </a>
          <a href="{{ route('books.destroy', $book->slug) }}" class="btn btn-outline-danger rounded-3 px-4 btn-delete" data-confirm="Delete {{ $book->title }}? This action cannot be undone.">
            <i class="bi bi-trash3 me-1"></i> Delete
          </a>
          <a href="{{ route('books.index') }}" class="btn btn-outline-secondary rounded-3 px-4 ms-sm-auto">All Books</a>
        </div>
      </div>
    </div>
  </div>
@endsection