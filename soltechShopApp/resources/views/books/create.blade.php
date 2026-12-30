@extends('layouts.main')

@section('title', 'Add New Book')
@section('page-title', 'Add New Book')
@section('page-subtitle', 'Register a new title in the SolTech Shop catalogue')

@section('topbar-actions')
  <a href="{{ route('books.index') }}" class="btn btn-outline-secondary btn-sm rounded-3 px-3 py-2">
    <i class="bi bi-arrow-left me-1"></i> Back to Books
  </a>
@endsection

@section('content')
  <div class="row justify-content-center">
    <div class="col-12 col-xl-9">
      <div class="st-card">
        <div class="st-card-header">
          <h2 class="h5 fw-bold mb-0 st-serif">Book Information</h2>
          <small class="text-secondary">Preview template &mdash; full form submission &amp; validation will be wired in Batch 3.</small>
        </div>
        <div class="p-4">
          <div class="row g-3">
            <div class="col-md-8">
              <label for="title" class="form-label fw-semibold">Title</label>
              <input type="text" id="title" class="form-control" placeholder="e.g. Clean Code">
            </div>
            <div class="col-md-4">
              <label for="isbn" class="form-label fw-semibold">ISBN</label>
              <input type="text" id="isbn" class="form-control" placeholder="978-0132350884">
            </div>
            <div class="col-md-6">
              <label for="author" class="form-label fw-semibold">Author</label>
              <input type="text" id="author" class="form-control" placeholder="e.g. Robert C. Martin">
            </div>
            <div class="col-md-2">
              <label for="price" class="form-label fw-semibold">Price (&euro;)</label>
              <input type="number" id="price" step="0.01" class="form-control" placeholder="38.50">
            </div>
            <div class="col-md-2">
              <label for="stock" class="form-label fw-semibold">Stock</label>
              <input type="number" id="stock" class="form-control" placeholder="10">
            </div>
            <div class="col-md-2">
              <label for="published_year" class="form-label fw-semibold">Year</label>
              <input type="number" id="published_year" class="form-control" placeholder="2024">
            </div>
            <div class="col-md-6">
              <label for="category_id" class="form-label fw-semibold">Category</label>
              <select id="category_id" class="form-select">
                <option selected>Select a category...</option>
              </select>
            </div>
            <div class="col-md-6">
              <label for="publisher_id" class="form-label fw-semibold">Publisher</label>
              <select id="publisher_id" class="form-select">
                <option selected>Select a publisher...</option>
              </select>
            </div>
            <div class="col-12">
              <label for="description" class="form-label fw-semibold">Description</label>
              <textarea id="description" rows="4" class="form-control" placeholder="Short book synopsis..."></textarea>
            </div>
            <div class="col-12">
              <label for="cover_image" class="form-label fw-semibold">Cover Image <span class="text-secondary fw-normal">(Optional)</span></label>
              <input type="file" id="cover_image" class="form-control" accept=".jpg,.jpeg,.png,.webp">
              <div class="form-text">Accepted formats: JPG, PNG, WEBP (max 2 MB).</div>
            </div>
          </div>

          <hr class="st-divider my-4">
          <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('books.index') }}" class="btn btn-outline-secondary rounded-3 px-4">Cancel</a>
            <button type="button" class="btn btn-st-primary px-4" disabled>
              <i class="bi bi-check2-circle me-1"></i> Save Book (Batch 3)
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection