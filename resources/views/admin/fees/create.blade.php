@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">➕ Add Course Fee Structure</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.fees.store') }}" method="POST">
        @csrf

        <!-- Select Course -->
        <div class="mb-3">
            <label class="form-label">Select Course</label>
            <select name="course_id" class="form-select" required>
                <option value="">-- Select Course --</option>
                @foreach($courses as $course)
                    <option value="{{ $course->id }}">{{ $course->name }}</option>
                @endforeach
            </select>
        </div>

        <!-- Total Fee -->
        <div class="mb-3">
            <label class="form-label">Total Fee</label>
            <input type="number" name="total_fee" class="form-control" required>
        </div>

        <!-- Installment Type -->
        <div class="mb-3">
            <label class="form-label">Installment Type</label>
            <select name="installment_type" class="form-select" required>
                <option value="">-- Select Type --</option>
                <option value="monthly">Monthly</option>
                <option value="quarterly">Quarterly</option>
                <option value="yearly">Yearly</option>
            </select>
        </div>

        <!-- Discount -->
        <div class="mb-3">
            <label class="form-label">Discount (if any)</label>
            <input type="number" name="discount" class="form-control">
        </div>

        <!-- Remarks -->
        <div class="mb-3">
            <label class="form-label">Remarks</label>
            <textarea name="remarks" class="form-control"></textarea>
        </div>

        <!-- Buttons -->
        <button type="submit" class="btn btn-success">Save</button>
        <a href="{{ route('admin.fees.index') }}" class="btn btn-secondary ms-2">Cancel</a>
    </form>
</div>
@endsection
