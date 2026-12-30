@extends('layouts.main')

@section('title', 'Add Category')
@section('page-title', 'Add New Category')
@section('page-subtitle', 'Create a new subject category for the book catalogue')

@section('topbar-actions')
  <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary btn-sm rounded-3 px-3 py-2">
    <i class="bi bi-arrow-left me-1"></i> Back to Categories
  </a>
@endsection

@section('content')
  <div class="row justify-content-center">
    <div class="col-12 col-lg-8">
      <div class="st-card">
        <div class="st-card-header">
          <h2 class="h5 fw-bold mb-0 st-serif">Category Details</h2>
          <small class="text-secondary">A unique URL slug is generated automatically from the name.</small>
        </div>
        <div class="p-4">
          <form action="{{ route('categories.store') }}" method="POST" novalidate>
            @csrf
            @include('categories._form')
          </form>
        </div>
      </div>
    </div>
  </div>
@endsection