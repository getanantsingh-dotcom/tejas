@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Manage Courses</h3>
        <a href="{{ route('admin.courses.create') }}" class="btn btn-success">Add New Course</a>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Search Form --}}
    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-6">
            <input type="text" name="q" class="form-control" value="{{ request('q') }}" placeholder="Search courses...">
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary w-100">Search</button>
        </div>
        @if(request('q'))
        <div class="col-md-2">
            <a href="{{ route('admin.courses.index') }}" class="btn btn-outline-secondary w-100">Reset</a>
        </div>
        @endif
    </form>

    {{-- Table --}}
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Course Name</th>
                    <th>Duration</th>
                    <th>Slug</th>
                    <th>Created</th>
                    <th class="text-center" style="width: 180px;">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->duration ?? '-' }}</td>
                    <td>{{ $course->slug ?? '-' }}</td>
                    <td>{{ $course->created_at ? $course->created_at->format('d M Y') : '-' }}</td>
                    <td class="text-center">
                        <div class="btn-group" role="group">
                            {{-- View Public Page --}}
                            @if(!empty($course->slug))
                                <a href="{{ route('courses.show', $course->slug) }}" 
                                   class="btn btn-outline-info btn-sm" target="_blank">
                                    View
                                </a>
                            @endif

                            {{-- Edit --}}
                            <a href="{{ route('courses.edit', $course->id) }}" 
                               class="btn btn-outline-primary btn-sm">
                               Edit
                            </a>

                            {{-- Delete --}}
                            <form action="{{ route('courses.destroy', $course->id) }}" 
                                  method="POST" 
                                  onsubmit="return confirm('Delete this course?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">No courses found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
