@extends('layouts.main')

@section('title', 'All Books')
@section('page-title', 'Books Catalogue')
@section('page-subtitle', 'Browse, filter, and manage SolTech Shop book inventory')

@section('topbar-actions')
  <a href="{{ route('books.create') }}" class="btn btn-st-amber btn-sm px-3 py-2">
    <i class="bi bi-plus-lg me-1"></i> Add New Book
  </a>
@endsection

@section('content')
  {{-- Live Store-Wide KPI Summary Strip --}}
  <div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
      <div class="st-kpi">
        <span class="st-kpi-icon emerald"><i class="bi bi-book"></i></span>
        <div>
          <div class="st-kpi-label">Total Titles</div>
          <div class="st-kpi-value">{{ $totalTitles }}</div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="st-kpi">
        <span class="st-kpi-icon sage"><i class="bi bi-box-seam"></i></span>
        <div>
          <div class="st-kpi-label">Units in Stock</div>
          <div class="st-kpi-value">{{ $totalUnits }}</div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="st-kpi">
        <span class="st-kpi-icon amber"><i class="bi bi-exclamation-triangle"></i></span>
        <div>
          <div class="st-kpi-label">Low Stock (&le; 5)</div>
          <div class="st-kpi-value">{{ $lowStock }}</div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="st-kpi">
        <span class="st-kpi-icon rose"><i class="bi bi-slash-circle"></i></span>
        <div>
          <div class="st-kpi-label">Out of Stock</div>
          <div class="st-kpi-value">{{ $outOfStock }}</div>
        </div>
      </div>
    </div>
  </div>

  {{-- Main Catalogue Card --}}
  <div class="st-card overflow-hidden">
    <div class="st-card-header d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2">
      <div>
        <h2 class="h5 fw-bold mb-0 st-serif">Inventory List</h2>
        <small class="text-secondary">Search by title, author, or ISBN, and filter by category, publisher, or stock level.</small>
      </div>
      <span class="st-badge st-badge-cat">
        <i class="bi bi-funnel"></i> {{ $books->total() }} {{ Str::plural('result', $books->total()) }}
      </span>
    </div>

    {{-- Live Search & Filter Toolbar (GET preserves filters in the URL) --}}
    <form action="{{ route('books.index') }}" method="GET" class="p-3 border-bottom" style="border-color: var(--st-border) !important; background: #fbfaf6;">
      <div class="row g-2 align-items-center">
        <div class="col-12 col-lg-3">
          <div class="input-group">
            <span class="input-group-text bg-white border-end-0" style="border-color: #d8d1c2; border-radius: 10px 0 0 10px;">
              <i class="bi bi-search text-secondary"></i>
            </span>
            <input type="text" name="search" value="{{ request('search') }}" class="form-control border-start-0" placeholder="Title, author, or ISBN...">
          </div>
        </div>
        <div class="col-6 col-lg-2">
          <select name="category_id" class="form-select">
            <option value="">All Categories</option>
            @foreach ($categories as $category)
              <option value="{{ $category->id }}" {{ (string) request('category_id') === (string) $category->id ? 'selected' : '' }}>
                {{ $category->name }}
              </option>
            @endforeach
          </select>
        </div>
        <div class="col-6 col-lg-2">
          <select name="publisher_id" class="form-select">
            <option value="">All Publishers</option>
            @foreach ($publishers as $publisher)
              <option value="{{ $publisher->id }}" {{ (string) request('publisher_id') === (string) $publisher->id ? 'selected' : '' }}>
                {{ $publisher->name }}
              </option>
            @endforeach
          </select>
        </div>
        <div class="col-6 col-lg-2">
          <select name="stock" class="form-select">
            <option value="">All Stock</option>
            <option value="in" {{ request('stock') === 'in' ? 'selected' : '' }}>In Stock (&gt; 5)</option>
            <option value="low" {{ request('stock') === 'low' ? 'selected' : '' }}>Low Stock (1&ndash;5)</option>
            <option value="out" {{ request('stock') === 'out' ? 'selected' : '' }}>Out of Stock (0)</option>
          </select>
        </div>
        <div class="col-6 col-lg-2">
          <select name="sort" class="form-select">
            <option value="title_asc" {{ $sort === 'title_asc' ? 'selected' : '' }}>Title A&ndash;Z</option>
            <option value="title_desc" {{ $sort === 'title_desc' ? 'selected' : '' }}>Title Z&ndash;A</option>
            <option value="price_asc" {{ $sort === 'price_asc' ? 'selected' : '' }}>Price: Low&ndash;High</option>
            <option value="price_desc" {{ $sort === 'price_desc' ? 'selected' : '' }}>Price: High&ndash;Low</option>
            <option value="stock_asc" {{ $sort === 'stock_asc' ? 'selected' : '' }}>Lowest Stock First</option>
            <option value="newest" {{ $sort === 'newest' ? 'selected' : '' }}>Newest Added</option>
          </select>
        </div>
        <div class="col-12 col-lg-1 d-flex gap-1">
          <button type="submit" class="btn btn-st-primary flex-fill px-2" title="Apply filters" data-bs-toggle="tooltip">
            <i class="bi bi-funnel-fill"></i>
          </button>
          @if ($hasFilters)
            <a href="{{ route('books.index') }}" class="btn btn-outline-secondary rounded-3 px-2" title="Clear filters" data-bs-toggle="tooltip">
              <i class="bi bi-x-lg"></i>
            </a>
          @endif
        </div>
      </div>
    </form>

    {{-- Live Eloquent Table --}}
    <div class="table-responsive">
      <table class="table st-table mb-0">
        <thead>
          <tr>
            <th>Book</th>
            <th>Author</th>
            <th>Category</th>
            <th>Publisher</th>
            <th class="text-end">Price</th>
            <th class="text-center">Stock</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($books as $book)
            <tr>
              <td>
                <div class="d-flex align-items-center gap-3">
                  @if ($book->cover_image)
                    <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}" class="st-cover-thumb">
                  @else
                    <span class="st-cover-thumb"><i class="bi bi-book"></i></span>
                  @endif
                  <div>
                    <a href="{{ route('books.show', $book->slug) }}" class="fw-semibold text-decoration-none" style="color: var(--st-emerald-deep);">
                      {{ $book->title }}
                    </a>
                    <div class="small text-secondary">{{ $book->isbn ?? 'No ISBN' }}</div>
                  </div>
                </div>
              </td>
              <td>{{ $book->author }}</td>
              <td><span class="st-badge st-badge-cat">{{ $book->category->name }}</span></td>
              <td>{{ $book->publisher->name }}</td>
              <td class="text-end fw-semibold">&euro;{{ number_format((float) $book->price, 2) }}</td>
              <td class="text-center">
                @if ($book->stock <= 0)
                  <span class="st-badge st-badge-out"><i class="bi bi-x-circle"></i> Out of stock</span>
                @elseif ($book->stock <= 5)
                  <span class="st-badge st-badge-low"><i class="bi bi-exclamation-triangle"></i> {{ $book->stock }} low stock</span>
                @else
                  <span class="st-badge st-badge-in"><i class="bi bi-check-circle"></i> {{ $book->stock }} in stock</span>
                @endif
              </td>
              <td class="text-end">
                <div class="d-inline-flex gap-1">
                  <a href="{{ route('books.show', $book->slug) }}" class="st-action-btn st-action-view" data-bs-toggle="tooltip" title="View">
                    <i class="bi bi-eye"></i>
                  </a>
                  <a href="{{ route('books.edit', $book->slug) }}" class="st-action-btn st-action-edit" data-bs-toggle="tooltip" title="Edit">
                    <i class="bi bi-pencil"></i>
                  </a>
                  <a href="{{ route('books.destroy', $book->slug) }}" class="st-action-btn st-action-delete btn-delete" data-confirm="Delete {{ $book->title }}? This action cannot be undone." data-bs-toggle="tooltip" title="Delete">
                    <i class="bi bi-trash3"></i>
                  </a>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="text-center py-5 text-secondary">
                <i class="bi bi-search fs-2 d-block mb-2"></i>
                @if ($hasFilters)
                  <p class="mb-2 fw-semibold">No books match your current search or filters.</p>
                  <a href="{{ route('books.index') }}" class="btn btn-outline-secondary btn-sm rounded-3 px-3">Clear all filters</a>
                @else
                  <p class="mb-2 fw-semibold">No books found in the catalogue.</p>
                  <a href="{{ route('books.create') }}" class="btn btn-st-primary btn-sm px-3">Add your first book</a>
                @endif
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    {{-- Pagination Footer --}}
    <div class="px-3 py-3 border-top d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2" style="border-color: var(--st-border) !important; background: #fbfaf6;">
      <small class="text-secondary">
        @if ($books->total() > 0)
          Showing <strong>{{ $books->firstItem() }}&ndash;{{ $books->lastItem() }}</strong> of <strong>{{ $books->total() }}</strong> {{ Str::plural('book', $books->total()) }}
        @else
          Showing 0 books
        @endif
      </small>
      <div>
        {{ $books->links() }}
      </div>
    </div>
  </div>
@endsection