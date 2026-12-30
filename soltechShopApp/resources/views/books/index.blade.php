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
  {{-- KPI Summary Strip (static preview; wired to live Eloquent counts in Batch 3/4) --}}
  <div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
      <div class="st-kpi">
        <span class="st-kpi-icon emerald"><i class="bi bi-book"></i></span>
        <div>
          <div class="st-kpi-label">Total Titles</div>
          <div class="st-kpi-value">10</div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="st-kpi">
        <span class="st-kpi-icon sage"><i class="bi bi-box-seam"></i></span>
        <div>
          <div class="st-kpi-label">Units in Stock</div>
          <div class="st-kpi-value">89</div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="st-kpi">
        <span class="st-kpi-icon amber"><i class="bi bi-exclamation-triangle"></i></span>
        <div>
          <div class="st-kpi-label">Low Stock (&le; 5)</div>
          <div class="st-kpi-value">3</div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="st-kpi">
        <span class="st-kpi-icon rose"><i class="bi bi-slash-circle"></i></span>
        <div>
          <div class="st-kpi-label">Out of Stock</div>
          <div class="st-kpi-value">1</div>
        </div>
      </div>
    </div>
  </div>

  {{-- Main Catalogue Card --}}
  <div class="st-card overflow-hidden">
    <div class="st-card-header d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2">
      <div>
        <h2 class="h5 fw-bold mb-0 st-serif">Inventory List</h2>
        <small class="text-secondary">Preview layout &mdash; live database records will be connected in branch 13-display-books.</small>
      </div>
      <span class="st-badge st-badge-cat"><i class="bi bi-database"></i> Ready for Eloquent</span>
    </div>

    {{-- Sample Filter Toolbar Preview --}}
    <div class="p-3 border-bottom" style="border-color: var(--st-border) !important; background: #fbfaf6;">
      <div class="row g-2">
        <div class="col-12 col-md-4">
          <div class="input-group">
            <span class="input-group-text bg-white border-end-0" style="border-color: #d8d1c2; border-radius: 10px 0 0 10px;">
              <i class="bi bi-search text-secondary"></i>
            </span>
            <input type="text" class="form-control border-start-0" placeholder="Search title, author, or ISBN..." disabled>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <select class="form-select" disabled>
            <option>All Categories</option>
          </select>
        </div>
        <div class="col-6 col-md-3">
          <select class="form-select" disabled>
            <option>All Publishers</option>
          </select>
        </div>
        <div class="col-12 col-md-2">
          <select class="form-select" disabled>
            <option>Sort: Title A&ndash;Z</option>
          </select>
        </div>
      </div>
    </div>

    {{-- Preview Table --}}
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
          <tr>
            <td>
              <div class="d-flex align-items-center gap-3">
                <span class="st-cover-thumb"><i class="bi bi-book"></i></span>
                <div>
                  <a href="{{ route('books.show', 'clean-code') }}" class="fw-semibold text-decoration-none" style="color: var(--st-emerald-deep);">Clean Code</a>
                  <div class="small text-secondary">978-0132350884</div>
                </div>
              </div>
            </td>
            <td>Robert C. Martin</td>
            <td><span class="st-badge st-badge-cat">Programming</span></td>
            <td>Prentice Hall</td>
            <td class="text-end fw-semibold">&euro;38.50</td>
            <td class="text-center"><span class="st-badge st-badge-in">14 in stock</span></td>
            <td class="text-end">
              <div class="d-inline-flex gap-1">
                <a href="{{ route('books.show', 'clean-code') }}" class="st-action-btn st-action-view" data-bs-toggle="tooltip" title="View"><i class="bi bi-eye"></i></a>
                <a href="{{ route('books.edit', 'clean-code') }}" class="st-action-btn st-action-edit" data-bs-toggle="tooltip" title="Edit"><i class="bi bi-pencil"></i></a>
                <a href="{{ route('books.destroy', 'clean-code') }}" class="st-action-btn st-action-delete btn-delete" data-bs-toggle="tooltip" title="Delete"><i class="bi bi-trash3"></i></a>
              </div>
            </td>
          </tr>
          <tr>
            <td>
              <div class="d-flex align-items-center gap-3">
                <span class="st-cover-thumb"><i class="bi bi-book"></i></span>
                <div>
                  <a href="{{ route('books.show', 'laravel-up-and-running') }}" class="fw-semibold text-decoration-none" style="color: var(--st-emerald-deep);">Laravel: Up &amp; Running</a>
                  <div class="small text-secondary">978-1098153267</div>
                </div>
              </div>
            </td>
            <td>Matt Stauffer</td>
            <td><span class="st-badge st-badge-cat">Web Development</span></td>
            <td>O'Reilly Media</td>
            <td class="text-end fw-semibold">&euro;44.00</td>
            <td class="text-center"><span class="st-badge st-badge-low">3 low stock</span></td>
            <td class="text-end">
              <div class="d-inline-flex gap-1">
                <a href="{{ route('books.show', 'laravel-up-and-running') }}" class="st-action-btn st-action-view" data-bs-toggle="tooltip" title="View"><i class="bi bi-eye"></i></a>
                <a href="{{ route('books.edit', 'laravel-up-and-running') }}" class="st-action-btn st-action-edit" data-bs-toggle="tooltip" title="Edit"><i class="bi bi-pencil"></i></a>
                <a href="{{ route('books.destroy', 'laravel-up-and-running') }}" class="st-action-btn st-action-delete btn-delete" data-bs-toggle="tooltip" title="Delete"><i class="bi bi-trash3"></i></a>
              </div>
            </td>
          </tr>
          <tr>
            <td>
              <div class="d-flex align-items-center gap-3">
                <span class="st-cover-thumb"><i class="bi bi-book"></i></span>
                <div>
                  <a href="{{ route('books.show', 'design-patterns') }}" class="fw-semibold text-decoration-none" style="color: var(--st-emerald-deep);">Design Patterns</a>
                  <div class="small text-secondary">978-0201633610</div>
                </div>
              </div>
            </td>
            <td>Erich Gamma et al.</td>
            <td><span class="st-badge st-badge-cat">Software Engineering</span></td>
            <td>Addison-Wesley</td>
            <td class="text-end fw-semibold">&euro;52.00</td>
            <td class="text-center"><span class="st-badge st-badge-out">Out of stock</span></td>
            <td class="text-end">
              <div class="d-inline-flex gap-1">
                <a href="{{ route('books.show', 'design-patterns') }}" class="st-action-btn st-action-view" data-bs-toggle="tooltip" title="View"><i class="bi bi-eye"></i></a>
                <a href="{{ route('books.edit', 'design-patterns') }}" class="st-action-btn st-action-edit" data-bs-toggle="tooltip" title="Edit"><i class="bi bi-pencil"></i></a>
                <a href="{{ route('books.destroy', 'design-patterns') }}" class="st-action-btn st-action-delete btn-delete" data-bs-toggle="tooltip" title="Delete"><i class="bi bi-trash3"></i></a>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
          <div class="px-3 py-3 border-top d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2" style="border-color: var(--st-border) !important; background: #fbfaf6;">
          <small class="text-secondary">Showing preview rows &mdash; live database count &amp; pagination coming next.</small>
          <small class="text-secondary"><i class="bi bi-shield-check me-1"></i>Search &amp; filters activate in Batch 4</small>
        </div>
  </div>
@endsection