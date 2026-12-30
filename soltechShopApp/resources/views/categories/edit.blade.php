@extends('layouts.main')

@section('title', 'Edit ' . $category->name)
@section('page-title', 'Edit Category')
@section('page-subtitle', 'Updating: ' . $category->name)

@section('topbar-actions')
  <a href="{{ route('categories.show', $category->slug) }}" class="btn btn-outline-secondary btn-sm rounded-3 px-3 py-2">
    <i class="bi bi-eye me-1"></i> View Category
  </a>
@endsection

@section('content')
  <div class="row justify-content-center">
    <div class="col-12 col-lg-8">
      <div class="st-card">
        <div class="st-card-header d-flex align-items-center justify-content-between gap-2">
          <div>
            <h2 class="h5 fw-bold mb-0 st-serif">Update Category</h2>
            <small class="text-secondary">The slug updates automatically only if you rename the category.</small>
          </div>
          <span class="st-badge st-badge-cat"><code>{{ $category->slug }}</code></span>
        </div>
        <div class="p-4">
          <form action="{{ route('categories.update', $category->slug) }}" method="POST" novalidate>
            @csrf
            @method('PUT')
            @include('categories._form')
          </form>
        </div>
      </div>
    </div>
  </div>
@endsection