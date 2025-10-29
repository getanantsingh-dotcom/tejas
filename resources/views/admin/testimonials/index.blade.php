@extends('layouts.app')

@section('content')
<div class="container py-4">
  <h3 class="mb-3">Student Testimonials</h3>

  <div class="card">
    <div class="card-body table-responsive">
      <table class="table table-bordered align-middle">
        <thead class="table-light">
          <tr>
            <th>#</th>
            <th>Photo</th>
            <th>Student Name</th>
            <th>Course</th>
            <th>Feedback</th>
            <th>Rating</th>
            <th>Status</th>
            <th>Action</th> {{-- ✅ Added --}}
          </tr>
        </thead>
        <tbody>
          @forelse($testimonials as $t)
            <tr>
              <td>{{ $loop->iteration }}</td>

              {{-- ✅ Student Photo --}}
              <td>
                @php
                  $photo = $t->admission->photo ?? null;
                  $photoUrl = $photo ? asset('storage/' . $photo) : asset('images/default-avatar.png');
                @endphp
                <img src="{{ $photoUrl }}" alt="Student Photo" width="50" height="50" class="rounded-circle border">
              </td>

              {{-- ✅ Student Name --}}
              <td>{{ $t->admission->student_name ?? 'N/A' }}</td>

              {{-- ✅ Course Name --}}
              <td>{{ $t->admission->course->name ?? 'N/A' }}</td>

              {{-- ✅ Feedback --}}
              <td>{{ $t->feedback }}</td>

              {{-- ✅ Rating Stars --}}
              <td>
                @for($i=1; $i<=5; $i++)
                  <i class="fa{{ $i <= $t->rating ? 's' : 'r' }} fa-star text-warning"></i>
                @endfor
              </td>

              {{-- ✅ Status --}}
              <td>
                <span class="badge bg-{{ $t->status == 'approved' ? 'success' : 'secondary' }}">
                  {{ ucfirst($t->status) }}
                </span>
              </td>

              {{-- ✅ Action Buttons --}}
              <td class="text-center">
                @if($t->status !== 'approved')
                  <form action="{{ route('admin.testimonials.approve', $t->id) }}" method="POST" class="d-inline">
  @csrf
  <button type="submit" class="btn btn-success btn-sm">
    <i class="fa fa-check"></i> Approve
  </button>
</form>

                @endif

                <form action="{{ route('admin.testimonials.destroy', $t->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this testimonial?')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-danger btn-sm">
                    <i class="fa fa-trash"></i> Delete
                  </button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="8" class="text-center text-muted">No testimonials found.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
