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

<div class="row g-3">
  <div class="col-md-6">
    <label for="name" class="form-label fw-semibold">Publisher Name <span class="text-danger">*</span></label>
    <input type="text" id="name" name="name" value="{{ old('name', $publisher->name ?? '') }}" class="form-control @error('name') is-invalid @enderror" placeholder="e.g. No Starch Press">
    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
  </div>
  <div class="col-md-6">
    <label for="email" class="form-label fw-semibold">Contact Email <span class="text-danger">*</span></label>
    <input type="email" id="email" name="email" value="{{ old('email', $publisher->email ?? '') }}" class="form-control @error('email') is-invalid @enderror" placeholder="sales@example.com">
    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
  </div>
  <div class="col-md-6">
    <label for="website" class="form-label fw-semibold">Website <span class="text-secondary fw-normal">(Optional)</span></label>
    <input type="url" id="website" name="website" value="{{ old('website', $publisher->website ?? '') }}" class="form-control @error('website') is-invalid @enderror" placeholder="https://www.example.com">
    @error('website') <div class="invalid-feedback">{{ $message }}</div> @enderror
  </div>
  <div class="col-md-6">
    <label for="address" class="form-label fw-semibold">Address / City <span class="text-secondary fw-normal">(Optional)</span></label>
    <input type="text" id="address" name="address" value="{{ old('address', $publisher->address ?? '') }}" class="form-control @error('address') is-invalid @enderror" placeholder="e.g. San Francisco, CA">
    @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
  </div>
</div>

<hr class="st-divider my-4">
<div class="d-flex justify-content-end gap-2">
  <a href="{{ route('publishers.index') }}" class="btn btn-outline-secondary rounded-3 px-4">Cancel</a>
  <button type="submit" class="btn btn-st-primary px-4">
    <i class="bi bi-check2-circle me-1"></i> {{ isset($publisher) ? 'Update Publisher' : 'Save Publisher' }}
  </button>
</div>