@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-3">Edit Subject</h1>

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.subjects.update', $subject->id) }}">
        @csrf
        @method('PUT')

        {{-- Course Dropdown --}}
        <div class="mb-3">
            <label class="form-label">Select Course <span class="text-danger">*</span></label>
            <select name="course_id" class="form-control" required>
                <option value="">-- Choose Course --</option>
                @foreach($courses as $c)
                    <option value="{{ $c->id }}" {{ $subject->course_id == $c->id ? 'selected' : '' }}>
                        {{ $c->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Subject Name --}}
        <div class="mb-3">
            <label class="form-label">Subject Name <span class="text-danger">*</span></label>
            <input type="text" name="subject_name"
                   value="{{ old('subject_name', $subject->subject_name) }}"
                   class="form-control" required>
        </div>

        {{-- Description --}}
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="3">{{ old('description', $subject->description) }}</textarea>
        </div>

        {{-- Buttons --}}
        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('admin.subjects.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
