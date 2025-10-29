@extends('layouts.app') {{-- आपकी admin layout --}}

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">✏️ Edit Fee Structure</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.fees.update', $fee->id) }}" method="POST">
        @csrf
        @method('PUT')

        <!-- Course Select -->
        <div class="mb-3">
            <label class="form-label">Course</label>
            <select name="course_id" class="form-select" required>
                <option value="">Select Course</option>
                @foreach ($courses as $course)
                    <option value="{{ $course->id }}" {{ $course->id == $fee->course_id ? 'selected' : '' }}>
                        {{ $course->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Total Fee -->
        <div class="mb-3">
            <label class="form-label">Total Fee</label>
            <input type="number" name="total_fee" class="form-control" value="{{ $fee->total_fee }}" required>
        </div>

        <!-- Installment Type -->
        <div class="mb-3">
            <label class="form-label">Installment Type</label>
            <select name="installment_type" class="form-select" required>
                <option value="">-- Select Type --</option>
                <option value="monthly" {{ $fee->installment_type == 'monthly' ? 'selected' : '' }}>Monthly</option>
                <option value="quarterly" {{ $fee->installment_type == 'quarterly' ? 'selected' : '' }}>Quarterly</option>
                <option value="yearly" {{ $fee->installment_type == 'yearly' ? 'selected' : '' }}>Yearly</option>
            </select>
        </div>

        <!-- Discount -->
        <div class="mb-3">
            <label class="form-label">Discount</label>
            <input type="number" name="discount" class="form-control" value="{{ $fee->discount ?? 0 }}">
        </div>

        <!-- Remarks -->
        <div class="mb-3">
            <label class="form-label">Remarks</label>
            <textarea name="remarks" class="form-control">{{ $fee->remarks }}</textarea>
        </div>

        <!-- Buttons -->
        <button type="submit" class="btn btn-primary">Update Fee</button>
        <a href="{{ route('admin.fees.index') }}" class="btn btn-secondary ms-2">Cancel</a>
    </form>
</div>
@endsection
