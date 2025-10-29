@extends('layouts.app')

@section('content')
<div class="container">
    <h2>👩‍🎓 Student Fees for {{ $fee->course->name ?? 'N/A' }}</h2>

    <h4>Course Total Fee: {{ $fee->total_fee }}</h4>
    <h5>Installment Type: {{ ucfirst($fee->installment_type) }}</h5>

    <table class="table table-bordered mt-4">
        <thead>
            <tr>
                <th>Admission ID</th>
                <th>Student Name</th>
                <th>Total Fee</th>
                <th>Discount</th>
                <th>Paid</th>
                <th>Due</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($studentFees as $studentFee)
                <tr>
                    <td>{{ $studentFee->admission->id }}</td>
                    <td>{{ $studentFee->admission->student_name ?? 'N/A' }}</td>
                    <td>{{ $studentFee->total_fee }}</td>
                    <td>{{ $studentFee->discount }}</td>
                    <td>{{ $studentFee->paid_fee }}</td>
                    <td>{{ $studentFee->due_fee }}</td>
                    <td>
                        <a href="{{ route('admin.fees.student', $studentFee->id) }}" 
                           class="btn btn-sm btn-primary">
                            View Fee Details
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No student fee records found for this course.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
