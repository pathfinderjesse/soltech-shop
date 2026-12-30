@extends('layouts.main')

@section('title', 'Edit Book')
@section('page-title', 'Edit Book')
@section('page-subtitle', 'Updating slug: ' . $slug)

@section('topbar-actions')
  <a href="{{ route('books.show', $slug) }}" class="btn btn-outline-secondary btn-sm rounded-3 px-3 py-2">
    <i class="bi bi-eye me-1"></i> View Details
  </a>
@endsection

@section('content')
  <div class="row justify-content-center">
    <div class="col-12 col-xl-9">
      <div class="st-card p-4">
        <h2 class="h5 fw-bold st-serif mb-1">Editing: {{ $slug }}</h2>
        <p class="text-secondary mb-3">
          In branch <code>18-updating-data</code>, both <strong>Create</strong> and <strong>Edit</strong> will share one reusable <code>books/_form.blade.php</code> partial.
        </p>
        <a href="{{ route('books.index') }}" class="btn btn-outline-secondary rounded-3 px-4">Cancel</a>
      </div>
    </div>
  </div>
@endsection