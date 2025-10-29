@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Inquiry</h2>

    <form action="{{ route('dashboard.inquiries.update', $inquiry->id) }}" method="POST">
        @csrf
        <div class="form-group">
            <label>Course ID</label>
            <input type="text" name="course_id" value="{{ $inquiry->course_id }}" class="form-control">
        </div>

        <div class="form-group">
            <label>Student Name</label>
            <input type="text" name="student_name" value="{{ $inquiry->student_name }}" class="form-control">
        </div>

        <div class="form-group">
            <label>Father Name</label>
            <input type="text" name="father_name" value="{{ $inquiry->father_name }}" class="form-control">
        </div>

        <div class="form-group">
            <label>Contact</label>
            <input type="text" name="contact" value="{{ $inquiry->contact }}" class="form-control">
        </div>

        <div class="form-group">
            <label>Gender</label>
            <input type="text" name="gender" value="{{ $inquiry->gender }}" class="form-control">
        </div>

        <div class="form-group">
            <label>Qualification</label>
            <input type="text" name="qualification" value="{{ $inquiry->qualification }}" class="form-control">
        </div>

        <div class="form-group">
            <label>Address</label>
            <textarea name="address" class="form-control">{{ $inquiry->address }}</textarea>
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('dashboard.inquiries') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
