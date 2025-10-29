@extends('layouts.student')

@section('content')
<div class="container py-5">
    <h3 class="mb-4">Give Feedback</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#feedbackModal">
        {{ $testimonial ? 'Update Feedback' : 'Give Feedback' }}
    </button>

    <!-- Modal -->
    <div class="modal fade" id="feedbackModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <form method="POST" action="{{ route('student.testimonial.store') }}">
            @csrf
            <div class="modal-header">
              <h5 class="modal-title">Student Feedback</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
              <div class="mb-3">
                <label class="form-label">Feedback</label>
                <textarea class="form-control" name="feedback" rows="3" required>{{ old('feedback', $testimonial->feedback ?? '') }}</textarea>
              </div>
              <div class="mb-3">
                <label class="form-label">Rating (1–5)</label>
                <input type="number" class="form-control" name="rating" min="1" max="5"
                       value="{{ old('rating', $testimonial->rating ?? '') }}" required>
              </div>
            </div>
            <div class="modal-footer">
              <button class="btn btn-success" type="submit">Save Feedback</button>
            </div>
          </form>
        </div>
      </div>
    </div>
</div>
@endsection
