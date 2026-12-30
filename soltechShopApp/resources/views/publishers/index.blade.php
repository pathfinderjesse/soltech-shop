@extends('layouts.main')

@section('title', 'Publishers')
@section('page-title', 'Publishers')
@section('page-subtitle', 'Manage book publisher contacts and catalogue links')

@section('topbar-actions')
  <a href="{{ route('publishers.create') }}" class="btn btn-st-amber btn-sm px-3 py-2">
    <i class="bi bi-plus-lg me-1"></i> Add Publisher
  </a>
@endsection

@section('content')
  <div class="st-card overflow-hidden">
    <div class="st-card-header d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2">
      <div>
        <h2 class="h5 fw-bold mb-0 st-serif">All Publishers</h2>
        <small class="text-secondary">Deleting a publisher also removes its assigned books via cascade delete.</small>
      </div>
      <span class="st-badge st-badge-cat"><i class="bi bi-building"></i> {{ $publishers->count() }} {{ Str::plural('publisher', $publishers->count()) }}</span>
    </div>

    <div class="table-responsive">
      <table class="table st-table mb-0">
        <thead>
          <tr>
            <th>Publisher</th>
            <th>Email</th>
            <th>Website</th>
            <th class="text-center">Books</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($publishers as $publisher)
            <tr>
              <td>
                <a href="{{ route('publishers.show', $publisher->slug) }}" class="fw-semibold text-decoration-none" style="color: var(--st-emerald-deep);">
                  {{ $publisher->name }}
                </a>
                @if ($publisher->address)
                  <div class="small text-secondary">{{ $publisher->address }}</div>
                @endif
              </td>
              <td>{{ $publisher->email }}</td>
              <td>
                @if ($publisher->website)
                  <a href="{{ $publisher->website }}" target="_blank" rel="noopener noreferrer" class="text-decoration-none" style="color: var(--st-emerald);">
                    {{ Str::limit($publisher->website, 32) }} <i class="bi bi-box-arrow-up-right small"></i>
                  </a>
                @else
                  <span class="text-secondary">&mdash;</span>
                @endif
              </td>
              <td class="text-center">
                <span class="st-badge st-badge-cat">{{ $publisher->books_count }} {{ Str::plural('book', $publisher->books_count) }}</span>
              </td>
              <td class="text-end">
                <div class="d-inline-flex gap-1">
                  <a href="{{ route('publishers.show', $publisher->slug) }}" class="st-action-btn st-action-view" data-bs-toggle="tooltip" title="View">
                    <i class="bi bi-eye"></i>
                  </a>
                  <a href="{{ route('publishers.edit', $publisher->slug) }}" class="st-action-btn st-action-edit" data-bs-toggle="tooltip" title="Edit">
                    <i class="bi bi-pencil"></i>
                  </a>
                  <a href="{{ route('publishers.destroy', $publisher->slug) }}" class="st-action-btn st-action-delete btn-delete" data-confirm="Delete {{ $publisher->name }}?{{ $publisher->books_count > 0 ? ' This will also delete ' . $publisher->books_count . ' associated ' . Str::plural('book', $publisher->books_count) . '.' : '' }}" data-bs-toggle="tooltip" title="Delete">
                    <i class="bi bi-trash3"></i>
                  </a>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="text-center py-5 text-secondary">
                <i class="bi bi-building fs-2 d-block mb-2"></i>
                <p class="mb-2 fw-semibold">No publishers yet.</p>
                <a href="{{ route('publishers.create') }}" class="btn btn-st-primary btn-sm px-3">Add your first publisher</a>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection