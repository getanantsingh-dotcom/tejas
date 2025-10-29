@extends('layouts.app')

@section('content')
<div class="container">
    <h2>📚 Course Fee Structures</h2>
    <a href="{{ route('admin.fees.create') }}" class="btn btn-primary mb-3">+ Add New Fee Structure</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Course</th>
                <th>Total Fee</th>
                <th>Installments</th>
                <th>Discount</th>
                <th>Remarks</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        @forelse($fees as $fee)
            <tr>
                <td>{{ $fee->course->name ?? 'N/A' }}</td>
                <td>{{ $fee->total_fee }}</td>
                <td>{{ $fee->installment_type }}</td>
                <td>{{ $fee->discount }}</td>
                <td>{{ $fee->remarks }}</td>
                <td>
                    <!-- Edit Button -->
                    <a href="{{ route('admin.fees.edit', $fee->id) }}" class="btn btn-sm btn-warning">Edit</a>

                    <!-- Delete Button -->
                    <form action="{{ route('admin.fees.destroy', $fee->id) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger"
                            onclick="return confirm('Delete this record?')">Delete</button>
                    </form>

                    <!-- New Button: View Student Fee Details -->
                    <a href="{{ route('admin.fees.course', $fee->id) }}" class="btn btn-sm btn-primary mt-1">
                        View Fee Details
                    </a>
                </td>
            </tr>
        @empty
            <tr><td colspan="6">No fee records found.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
