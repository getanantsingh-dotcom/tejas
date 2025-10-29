@extends('layouts.app')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-9"> <!-- Form width reduced and centered for a better look on large screens -->
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="display-6 fw-bold text-dark">
                    <i class="bi bi-pencil-square me-2 text-primary"></i> Edit Multiple Choice Question
                </h1>
                <a href="{{ route('admin.mcq.index') }}" class="btn btn-secondary rounded-pill shadow-sm">
                    <i class="bi bi-arrow-left me-1"></i> Back to Dashboard
                </a>
            </div>

            <!-- Success Message -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- Main Edit Card (More Colorful and Impressive) -->
            <div class="card shadow-xl border-5 border-start border-primary rounded-4"> <!-- Stronger shadow and primary color vertical accent -->
                <div class="card-header bg-primary text-white p-4 rounded-top-4"> <!-- Colorful header -->
                    <h5 class="mb-0 fw-semibold">
                        MCQ ID: <span class="badge bg-white text-primary ms-1">#{{ $mcq->id }}</span> <!-- Badge color inverted for contrast -->
                    </h5>
                </div>
                <div class="card-body p-4 p-md-5">
                    <form method="POST" action="{{ route('admin.mcq.update', $mcq->id) }}">
                        @csrf
                        @method('PUT')

                        <!-- Course Selection -->
                        <div class="mb-4">
                            <label for="course_id" class="form-label fw-semibold text-primary">Course</label> <!-- Label accent -->
                            <select name="course_id" id="course_id" class="form-select form-select-lg rounded-3 border-primary" required> <!-- Input border accent -->
                                <option value="">Select Course</option>
                                @foreach($courses as $course)
                                    <option value="{{ $course->id }}" {{ $mcq->course_id == $course->id ? 'selected' : '' }}>
                                        {{ $course->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Question Text -->
                        <div class="mb-4">
                            <label for="question" class="form-label fw-semibold text-primary">Question Text</label> <!-- Label accent -->
                            <textarea name="question" id="question" rows="4" class="form-control rounded-3 border-primary" required>{{ $mcq->question }}</textarea> <!-- Input border accent -->
                        </div>

                        <!-- Options -->
                        <h6 class="mb-3 fw-bold text-dark border-bottom pb-2">Options</h6>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="option_a" class="form-label text-muted">Option A</label>
                                <input type="text" name="option_a" id="option_a" class="form-control rounded-3 border-info" value="{{ $mcq->option_a }}" required> <!-- Option input border accent -->
                            </div>
                            <div class="col-md-6">
                                <label for="option_b" class="form-label text-muted">Option B</label>
                                <input type="text" name="option_b" id="option_b" class="form-control rounded-3 border-info" value="{{ $mcq->option_b }}" required> <!-- Option input border accent -->
                            </div>
                            <div class="col-md-6">
                                <label for="option_c" class="form-label text-muted">Option C</label>
                                <input type="text" name="option_c" id="option_c" class="form-control rounded-3 border-info" value="{{ $mcq->option_c }}" required> <!-- Option input border accent -->
                            </div>
                            <div class="col-md-6">
                                <label for="option_d" class="form-label text-muted">Option D</label>
                                <input type="text" name="option_d" id="option_d" class="form-control rounded-3 border-info" value="{{ $mcq->option_d }}" required> <!-- Option input border accent -->
                            </div>
                        </div>

                        <!-- Correct Option & Set Number -->
                        <div class="row g-3 mb-5 align-items-center">
                            <div class="col-md-6">
                                <label for="correct_option" class="form-label fw-semibold text-success">Correct Answer</label>
                                <select name="correct_option" id="correct_option" class="form-select rounded-3 border-success border-2" required>
                                    <option value="" disabled>Select Correct Option</option>
                                    <option value="a" {{ $mcq->correct_option == 'a' ? 'selected' : '' }}>A</option>
                                    <option value="b" {{ $mcq->correct_option == 'b' ? 'selected' : '' }}>B</option>
                                    <option value="c" {{ $mcq->correct_option == 'c' ? 'selected' : '' }}>C</option>
                                    <option value="d" {{ $mcq->correct_option == 'd' ? 'selected' : '' }}>D</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="set_number" class="form-label fw-semibold text-muted">Set Number</label>
                                <input type="number" name="set_number" id="set_number" placeholder="Set Number (e.g., 1)" 
                                       class="form-control rounded-3 border-muted" 
                                       value="{{ $mcq->set_number ?? 1 }}" min="1">
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex justify-content-end gap-3 pt-3 border-top">
                            <a href="{{ route('admin.mcq.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
                                <i class="bi bi-x-circle me-2"></i> Cancel
                            </a>
                            <button type="submit" class="btn btn-primary btn-lg rounded-pill px-5 shadow-sm">
                                <i class="bi bi-save me-2"></i> Update MCQ
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
