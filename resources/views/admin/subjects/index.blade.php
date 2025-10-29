@extends('layouts.app') {{-- आपका admin layout --}}

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 style=" font-size:30px;">Subjects</h1>

        <div>
            {{-- ✅ Add Subject --}}
            <a href="{{ route('admin.subjects.create') }}" class="btn btn-primary">
                + Add Subject
            </a>

            {{-- ✅ Add Chapter (global) --}}
            <a href="{{ route('admin.chapters.index') }}" class="btn btn-success">
                + Add Chapter
            </a>
            {{--Add Topics--}}
            <a href="{{ route('admin.topics.index') }}" class="btn btn-secondary">
                + Add Topics
            </a>
         {{--Add Metrials--}}
            <a href="{{ route('admin.materials.index') }}" class="btn btn-success">
                + Add Metrials
            </a>

        </div>
    </div>

    @if($subjects->count())
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Subject Name</th>
                    <th>Course</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($subjects as $subject)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $subject->subject_name }}</td>
                        <td>{{ $subject->course->name ?? '-' }}</td>
                        <td>{{ $subject->description ?? '-' }}</td>
                        <td>
                            {{-- ✅ Edit --}}
                            <a href="{{ route('admin.subjects.edit', $subject->id) }}" 
                               class="btn btn-sm btn-warning">Edit</a>

                            {{-- ✅ Delete --}}
                            <form action="{{ route('admin.subjects.destroy', $subject->id) }}" 
                                  method="POST" 
                                  class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" 
                                        class="btn btn-sm btn-danger"
                                        onclick="return confirm('Delete this subject?')">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>No subjects found. Add one!</p>
    @endif
</div>
@endsection
