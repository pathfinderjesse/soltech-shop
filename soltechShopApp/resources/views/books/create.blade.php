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
          <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data" novalidate>
            @csrf
            @include('books._form')
          </form>
        </div>
      </div>
    </div>
  </div>
@endsection