@extends('layouts.app')

@section('content')
<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Create Course</h3>
    <a href="{{ route('admin.courses.index') }}" class="btn btn-light">Back</a>
  </div>

  {{-- Success/Error Message --}}
  @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
  @endif
  @if($errors->any())
      <div class="alert alert-danger">
          <ul class="mb-0">
              @foreach($errors->all() as $err)
                  <li>{{ $err }}</li>
              @endforeach
          </ul>
      </div>
  @endif

  <form method="POST" action="{{ route('admin.courses.store') }}" enctype="multipart/form-data">
      @csrf

      <div class="row g-3">
          {{-- Name --}}
          <div class="col-md-6">
              <label class="form-label">Name *</label>
              <input name="name" class="form-control" value="{{ old('name') }}" required>
          </div>

          {{-- Duration --}}
          <div class="col-md-3">
              <label class="form-label">Duration</label>
              <input name="duration" class="form-control" value="{{ old('duration') }}" placeholder="e.g. 3 Months">
          </div>

          {{-- Status --}}
          <div class="col-md-3">
              <label class="form-label">Status</label>
              <select name="status" class="form-select">
                  @foreach(['draft','active','inactive'] as $st)
                      <option value="{{ $st }}" @selected(old('status')===$st)>{{ ucfirst($st) }}</option>
                  @endforeach
              </select>
          </div>

          {{-- Short Description --}}
          <div class="col-12">
              <label class="form-label">Short Description</label>
              <textarea name="short_desc" class="form-control" rows="2">{{ old('short_desc') }}</textarea>
          </div>

          {{-- Long Description --}}
          <div class="col-12">
              <label class="form-label">Long Description</label>
              <textarea name="long_desc" class="form-control" rows="6">{{ old('long_desc') }}</textarea>
          </div>

          {{-- Pricing --}}
          <div class="col-md-3">
              <label class="form-label">Price</label>
              <input type="number" step="0.01" name="price" class="form-control" value="{{ old('price') }}">
          </div>
          <div class="col-md-3">
              <label class="form-label">Offer Price</label>
              <input type="number" step="0.01" name="offer_price" class="form-control" value="{{ old('offer_price') }}">
          </div>

          {{-- Feature Flags --}}
          <div class="col-md-3">
              <label class="form-label">Featured?</label>
              <select name="is_featured" class="form-select">
                  <option value="0" @selected(old('is_featured')==0)>No</option>
                  <option value="1" @selected(old('is_featured')==1)>Yes</option>
              </select>
          </div>

          <div class="col-md-3">
              <label class="form-label">EMI Available?</label>
              <select name="emi_available" class="form-select">
                  <option value="0" @selected(old('emi_available')==0)>No</option>
                  <option value="1" @selected(old('emi_available')==1)>Yes</option>
              </select>
          </div>

          {{-- Images --}}
          <div class="col-md-4">
              <label class="form-label">Thumbnail</label>
              <input type="file" name="thumbnail" class="form-control">
              <div class="form-text text-muted">Accepted: jpg, png, webp. Max 2MB.</div>
          </div>

          <div class="col-md-4">
              <label class="form-label">Banner</label>
              <input type="file" name="banner_image" class="form-control">
              <div class="form-text text-muted">Accepted: jpg, png, webp. Max 4MB.</div>
          </div>

          <div class="col-md-4">
              <label class="form-label">Certificate Image</label>
              <input type="file" name="certificate_image" class="form-control">
              <div class="form-text text-muted">Accepted: jpg, png, webp. Max 4MB.</div>
          </div>

          {{-- SEO --}}
          <div class="col-md-6">
              <label class="form-label">Meta Title</label>
              <input name="meta_title" class="form-control" value="{{ old('meta_title') }}">
          </div>
          <div class="col-md-6">
              <label class="form-label">Meta Description</label>
              <input name="meta_description" class="form-control" value="{{ old('meta_description') }}">
          </div>

          {{-- Slug --}}
          <div class="col-md-4">
              <label class="form-label">Slug</label>
              <input name="slug" class="form-control" value="{{ old('slug') }}">
              <div class="form-text text-muted">Optional — leave blank to auto-generate.</div>
          </div>

          {{-- Submit --}}
          <div class="col-12 mt-3">
              <button type="submit" class="btn btn-primary">Save</button>
              <a href="{{ route('admin.courses.index') }}" class="btn btn-secondary">Cancel</a>
          </div>
      </div>
  </form>
</div>
@endsection
