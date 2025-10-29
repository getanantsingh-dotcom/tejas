@extends('layouts.app')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <!-- Centered content block, max width of large screen size -->
        <div class="col-lg-8 col-xl-7"> 
            
            <!-- Header and Back Button -->
            <div class="d-flex justify-content-between align-items-center mb-4 p-4 bg-primary text-white rounded-4 shadow-lg">
                <h1 class="display-6 fw-bold mb-0">
                    <i class="bi bi-cloud-arrow-up-fill me-2"></i> Upload New E-Book
                </h1>
                <a href="{{ route('admin.books.index') }}" class="btn btn-light text-primary rounded-pill px-4 shadow-sm fw-semibold">
                    <i class="bi bi-arrow-left me-1"></i> Back to List
                </a>
            </div>

            <!-- Error Messages -->
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm mb-4 border-start border-5 border-danger" role="alert">
                    <h5 class="alert-heading fw-bold"><i class="bi bi-exclamation-triangle-fill me-2"></i> Validation Errors</h5>
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- Main Form Card -->
            <div class="card shadow-xl border-0 rounded-4">
                <div class="card-header bg-white p-4 rounded-top-4 border-bottom">
                    <h5 class="mb-0 text-dark fw-semibold">Fill in the Book Details</h5>
                    <small class="text-muted">Fields marked with (*) are required.</small>
                </div>
                
                <div class="card-body p-4 p-md-5">
                    <form action="{{ route('admin.books.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- Course Selection -->
                        <div class="mb-4">
                            <label for="course_id" class="form-label fw-semibold text-primary">Course *</label>
                            <select name="course_id" id="course_id" class="form-select form-select-lg rounded-3 border-primary" required>
                                <option value="">-- Select Course --</option>
                                @foreach($courses as $course)
                                    <option value="{{ $course->id }}" @selected(old('course_id') == $course->id)>{{ $course->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Title -->
                        <div class="mb-4">
                            <label for="title" class="form-label fw-semibold text-primary">Title *</label>
                            <input type="text" name="title" id="title" value="{{ old('title') }}" placeholder="e.g., Modern Physics Handbook" class="form-control form-control-lg rounded-3 border-primary" required>
                        </div>

                        <!-- Author -->
                        <div class="mb-4">
                            <label for="author" class="form-label fw-semibold text-info">Author</label>
                            <input type="text" name="author" id="author" value="{{ old('author') }}" placeholder="e.g., Dr. A. P. Sharma" class="form-control form-control-lg rounded-3 border-info">
                        </div>

                        <!-- Cover Image & PDF Uploads (File Inputs) -->
                        <div class="row g-4 mb-4">
                            <div class="col-md-6">
                                <label for="cover_image" class="form-label fw-semibold text-success">Cover Image (optional)</label>
                                <input type="file" name="cover_image" id="cover_image" accept="image/*" class="form-control rounded-3">
                                <small class="text-muted">Recommended: JPEG or PNG.</small>
                            </div>
                            <div class="col-md-6">
                                <label for="file_path" class="form-label fw-semibold text-danger">Upload PDF *</label>
                                <input type="file" name="file_path" id="file_path" accept="application/pdf" class="form-control rounded-3" required>
                                <small class="text-muted">Only PDF files are accepted.</small>
                            </div>
                        </div>

                        <!-- Status -->
                        <div class="mb-5">
                            <label for="status" class="form-label fw-semibold text-secondary">Status</label>
                            <select name="status" id="status" class="form-select rounded-3 border-secondary">
                                <option value="published" @selected(old('status') == 'published')>Published (Available to users)</option>
                                <option value="draft" @selected(old('status') == 'draft')>Draft (Only visible to admin)</option>
                            </select>
                        </div>

                        <!-- Submit Button -->
                        <div class="d-grid pt-3 border-top">
                            <button type="submit" class="btn btn-primary btn-lg rounded-pill px-5 shadow-lg">
                                <i class="bi bi-upload me-2"></i> Finalize and Upload Book
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
