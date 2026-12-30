@extends('layouts.main')

@section('title', 'Edit ' . $publisher->name)
@section('page-title', 'Edit Publisher')
@section('page-subtitle', 'Updating: ' . $publisher->name)

@section('topbar-actions')
  <a href="{{ route('publishers.show', $publisher->slug) }}" class="btn btn-outline-secondary btn-sm rounded-3 px-3 py-2">
    <i class="bi bi-eye me-1"></i> View Publisher
  </a>
@endsection

@section('content')
  <div class="row justify-content-center">
    <div class="col-12 col-lg-9">
      <div class="st-card">
        <div class="st-card-header d-flex align-items-center justify-content-between gap-2">
          <div>
            <h2 class="h5 fw-bold mb-0 st-serif">Update Publisher</h2>
            <small class="text-secondary">The slug updates automatically only if you rename the publisher.</small>
          </div>
          <span class="st-badge st-badge-cat"><code>{{ $publisher->slug }}</code></span>
        </div>
        <div class="p-4">
          <form action="{{ route('publishers.update', $publisher->slug) }}" method="POST" novalidate>
            @csrf
            @method('PUT')
            @include('publishers._form')
          </form>
        </div>
      </div>
    </div>
  </div>
@endsection