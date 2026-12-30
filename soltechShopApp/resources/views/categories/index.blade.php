@extends('layouts.main')

@section('title', 'Categories')
@section('page-title', 'Categories')
@section('page-subtitle', 'Organise SolTech Shop titles by subject area')

@section('topbar-actions')
  <a href="{{ route('categories.create') }}" class="btn btn-st-amber btn-sm px-3 py-2">
    <i class="bi bi-plus-lg me-1"></i> Add Category
  </a>
@endsection

@section('content')
  <div class="st-card overflow-hidden">
    <div class="st-card-header d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2">
      <div>
        <h2 class="h5 fw-bold mb-0 st-serif">All Categories</h2>
        <small class="text-secondary">Deleting a category also removes its assigned books via cascade delete.</small>
      </div>
      <span class="st-badge st-badge-cat"><i class="bi bi-tags"></i> {{ $categories->count() }} {{ Str::plural('category', $categories->count()) }}</span>
    </div>

    <div class="table-responsive">
      <table class="table st-table mb-0">
        <thead>
          <tr>
            <th>Category</th>
            <th>Slug</th>
            <th>Description</th>
            <th class="text-center">Books</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($categories as $category)
            <tr>
              <td>
                <a href="{{ route('categories.show', $category->slug) }}" class="fw-semibold text-decoration-none" style="color: var(--st-emerald-deep);">
                  {{ $category->name }}
                </a>
              </td>
              <td><code>{{ $category->slug }}</code></td>
              <td class="text-secondary">{{ Str::limit($category->description ?? '—', 70) }}</td>
              <td class="text-center">
                <span class="st-badge st-badge-cat">{{ $category->books_count }} {{ Str::plural('book', $category->books_count) }}</span>
              </td>
              <td class="text-end">
                <div class="d-inline-flex gap-1">
                  <a href="{{ route('categories.show', $category->slug) }}" class="st-action-btn st-action-view" data-bs-toggle="tooltip" title="View">
                    <i class="bi bi-eye"></i>
                  </a>
                  <a href="{{ route('categories.edit', $category->slug) }}" class="st-action-btn st-action-edit" data-bs-toggle="tooltip" title="Edit">
                    <i class="bi bi-pencil"></i>
                  </a>
                  <a href="{{ route('categories.destroy', $category->slug) }}" class="st-action-btn st-action-delete btn-delete" data-confirm="Delete {{ $category->name }}?{{ $category->books_count > 0 ? ' This will also delete ' . $category->books_count . ' associated ' . Str::plural('book', $category->books_count) . '.' : '' }}" data-bs-toggle="tooltip" title="Delete">
                    <i class="bi bi-trash3"></i>
                  </a>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="text-center py-5 text-secondary">
                <i class="bi bi-tags fs-2 d-block mb-2"></i>
                <p class="mb-2 fw-semibold">No categories yet.</p>
                <a href="{{ route('categories.create') }}" class="btn btn-st-primary btn-sm px-3">Add your first category</a>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection