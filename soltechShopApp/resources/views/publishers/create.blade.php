@extends('layouts.main')

@section('title', 'Add Publisher')
@section('page-title', 'Add New Publisher')
@section('page-subtitle', 'Register a new publishing house for SolTech Shop')

@section('topbar-actions')
  <a href="{{ route('publishers.index') }}" class="btn btn-outline-secondary btn-sm rounded-3 px-3 py-2">
    <i class="bi bi-arrow-left me-1"></i> Back to Publishers
  </a>
@endsection

@section('content')
  <div class="row justify-content-center">
    <div class="col-12 col-lg-9">
      <div class="st-card">
        <div class="st-card-header">
          <h2 class="h5 fw-bold mb-0 st-serif">Publisher Details</h2>
          <small class="text-secondary">Include <code>https://</code> if entering a website URL.</small>
        </div>
        <div class="p-4">
          <form action="{{ route('publishers.store') }}" method="POST" novalidate>
            @csrf
            @include('publishers._form')
          </form>
        </div>
      </div>
    </div>
  </div>
@endsection