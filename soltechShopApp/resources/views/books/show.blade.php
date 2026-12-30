@extends('layouts.main')

@section('title', 'Book Details')
@section('page-title', 'Book Details')
@section('page-subtitle', 'Viewing record slug: ' . $slug)

@section('topbar-actions')
  <a href="{{ route('books.edit', $slug) }}" class="btn btn-st-amber btn-sm px-3 py-2">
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
        <div class="st-cover-lg">
          <i class="bi bi-book fs-1 mb-2"></i>
          <span class="small fw-semibold px-3 text-center">Cover Preview</span>
        </div>
        <div class="d-flex gap-2 mt-3 w-100" style="max-width: 220px;">
          <button type="button" class="btn btn-outline-danger btn-sm flex-fill rounded-3" disabled>&minus;1 Sold</button>
          <button type="button" class="btn btn-outline-success btn-sm flex-fill rounded-3" disabled>+1 Stock</button>
        </div>
      </div>

      <div class="col-12 col-md-8 col-lg-9">
        <span class="st-badge st-badge-cat mb-2"><i class="bi bi-link-45deg"></i> /books/{{ $slug }}</span>
        <h2 class="st-serif fw-bold mb-1" style="color: var(--st-emerald-deep);">
          {{ ucwords(str_replace('-', ' ', $slug)) }}
        </h2>
        <p class="text-secondary mb-4">Static layout preview &mdash; live database fields will load in branch 14-show-book-details.</p>

        <div class="row g-3">
          <div class="col-6 col-sm-4">
            <div class="small text-uppercase text-secondary fw-bold">Price</div>
            <div class="fw-bold fs-5">&euro;38.50</div>
          </div>
          <div class="col-6 col-sm-4">
            <div class="small text-uppercase text-secondary fw-bold">Stock Status</div>
            <div><span class="st-badge st-badge-in">14 in stock</span></div>
          </div>
          <div class="col-6 col-sm-4">
            <div class="small text-uppercase text-secondary fw-bold">Published</div>
            <div class="fw-semibold">2008</div>
          </div>
        </div>

        <hr class="st-divider my-4">
        <div class="d-flex flex-wrap gap-2">
          <a href="{{ route('books.edit', $slug) }}" class="btn btn-st-primary px-4">
            <i class="bi bi-pencil me-1"></i> Edit Book
          </a>
          <a href="{{ route('books.index') }}" class="btn btn-outline-secondary rounded-3 px-4">All Books</a>
        </div>
      </div>
    </div>
  </div>
@endsection