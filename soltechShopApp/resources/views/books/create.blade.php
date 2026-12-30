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
          <small class="text-secondary">Fields marked with <span class="text-danger">*</span> are required.</small>
        </div>
        <div class="p-4">
          @if ($errors->any())
            <div class="alert alert-danger rounded-3 border-0 mb-4" role="alert">
              <div class="fw-semibold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i> Please fix the highlighted fields:</div>
              <ul class="mb-0 small ps-3">
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
          @endif

          <form action="{{ route('books.store') }}" method="POST" novalidate>
            @csrf
            <div class="row g-3">
              <div class="col-md-8">
                <label for="title" class="form-label fw-semibold">Title <span class="text-danger">*</span></label>
                <input type="text" id="title" name="title" value="{{ old('title') }}" class="form-control @error('title') is-invalid @enderror" placeholder="e.g. Clean Code">
                @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
              </div>
              <div class="col-md-4">
                <label for="isbn" class="form-label fw-semibold">ISBN</label>
                <input type="text" id="isbn" name="isbn" value="{{ old('isbn') }}" class="form-control @error('isbn') is-invalid @enderror" placeholder="978-0132350884">
                @error('isbn') <div class="invalid-feedback">{{ $message }}</div> @enderror
              </div>
              <div class="col-md-6">
                <label for="author" class="form-label fw-semibold">Author <span class="text-danger">*</span></label>
                <input type="text" id="author" name="author" value="{{ old('author') }}" class="form-control @error('author') is-invalid @enderror" placeholder="e.g. Robert C. Martin">
                @error('author') <div class="invalid-feedback">{{ $message }}</div> @enderror
              </div>
              <div class="col-md-2">
                <label for="price" class="form-label fw-semibold">Price (&euro;) <span class="text-danger">*</span></label>
                <input type="number" id="price" name="price" value="{{ old('price') }}" step="0.01" min="0" class="form-control @error('price') is-invalid @enderror" placeholder="38.50">
                @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
              </div>
              <div class="col-md-2">
                <label for="stock" class="form-label fw-semibold">Stock <span class="text-danger">*</span></label>
                <input type="number" id="stock" name="stock" value="{{ old('stock') }}" step="1" min="0" class="form-control @error('stock') is-invalid @enderror" placeholder="10">
                @error('stock') <div class="invalid-feedback">{{ $message }}</div> @enderror
              </div>
              <div class="col-md-2">
                <label for="published_year" class="form-label fw-semibold">Year</label>
                <input type="number" id="published_year" name="published_year" value="{{ old('published_year') }}" class="form-control @error('published_year') is-invalid @enderror" placeholder="2024">
                @error('published_year') <div class="invalid-feedback">{{ $message }}</div> @enderror
              </div>
              <div class="col-md-6">
                <label for="category_id" class="form-label fw-semibold">Category <span class="text-danger">*</span></label>
                <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror">
                  <option value="">Select a category...</option>
                  @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ (string) old('category_id') === (string) $category->id ? 'selected' : '' }}>
                      {{ $category->name }}
                    </option>
                  @endforeach
                </select>
                @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
              </div>
              <div class="col-md-6">
                <label for="publisher_id" class="form-label fw-semibold">Publisher <span class="text-danger">*</span></label>
                <select id="publisher_id" name="publisher_id" class="form-select @error('publisher_id') is-invalid @enderror">
                  <option value="">Select a publisher...</option>
                  @foreach ($publishers as $publisher)
                    <option value="{{ $publisher->id }}" {{ (string) old('publisher_id') === (string) $publisher->id ? 'selected' : '' }}>
                      {{ $publisher->name }}
                    </option>
                  @endforeach
                </select>
                @error('publisher_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
              </div>
              <div class="col-12">
                <label for="description" class="form-label fw-semibold">Description <span class="text-danger">*</span></label>
                <textarea id="description" name="description" rows="4" class="form-control @error('description') is-invalid @enderror" placeholder="Short book synopsis...">{{ old('description') }}</textarea>
                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
              </div>
              <div class="col-12">
                <label for="cover_image" class="form-label fw-semibold">Cover Image <span class="text-secondary fw-normal">(Optional)</span></label>
                <input type="file" id="cover_image" name="cover_image" class="form-control" accept=".jpg,.jpeg,.png,.webp" disabled>
                <div class="form-text">Cover image upload will be enabled in Batch 4 (branch <code>22-cover-upload-and-stock</code>).</div>
              </div>
            </div>

            <hr class="st-divider my-4">
            <div class="d-flex justify-content-end gap-2">
              <a href="{{ route('books.index') }}" class="btn btn-outline-secondary rounded-3 px-4">Cancel</a>
              <button type="submit" class="btn btn-st-primary px-4">
                <i class="bi bi-check2-circle me-1"></i> Save Book
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
@endsection