@extends('layouts.main')

@section('title', 'Edit ' . $book->title)
@section('page-title', 'Edit Book')
@section('page-subtitle', 'Updating: ' . $book->title)

@section('topbar-actions')
  <a href="{{ route('books.show', $book->slug) }}" class="btn btn-outline-secondary btn-sm rounded-3 px-3 py-2">
    <i class="bi bi-eye me-1"></i> View Details
  </a>
@endsection

@section('content')
  <div class="row justify-content-center">
    <div class="col-12 col-xl-9">
      <div class="st-card">
        <div class="st-card-header d-flex align-items-center justify-content-between gap-2">
          <div>
            <h2 class="h5 fw-bold mb-0 st-serif">Update Book Information</h2>
            <small class="text-secondary">Slug updates automatically only if you change the title.</small>
          </div>
          <span class="st-badge st-badge-cat"><code>{{ $book->slug }}</code></span>
        </div>
        <div class="p-4">
          <form action="{{ route('books.update', $book->slug) }}" method="POST" enctype="multipart/form-data" novalidate>
            @csrf
            @method('PUT')
            @include('books._form')
          </form>
        </div>
      </div>
    </div>
  </div>
@endsection