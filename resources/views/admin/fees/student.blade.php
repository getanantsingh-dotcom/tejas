@extends('layouts.app')

@section('content')
<div class="container">
    <h2>💳 Student Fee Details</h2>

    <h4>Student: {{ $fee->admission->student_name ?? 'N/A' }}</h4>
    <p>Course: {{ $fee->course->name ?? '' }}</p>
    <p><strong>Total Fee:</strong> {{ $fee->total_fee }}</p>
    <p><strong>Discount:</strong> {{ $fee->discount }}</p>
    <p><strong>Paid Fee:</strong> {{ $fee->paid_fee }}</p>
    <p><strong>Due Fee:</strong> {{ $fee->due_fee }}</p>

    <h5 class="mt-4">📅 Installments</h5>
    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Due Date</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Transactions</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        @forelse($fee->installments as $ins)
            <tr>
                <td>{{ \Carbon\Carbon::parse($ins->due_date)->format('d M Y') }}</td>
                <td>{{ number_format($ins->installment_amount, 2) }}</td>
                <td>
                    @if($ins->status == 'paid')
                        <span class="badge bg-success">Paid ✅</span>
                    @elseif($ins->status == 'partial')
                        <span class="badge bg-info text-dark">Partial ⏳</span>
                    @else
                        <span class="badge bg-warning">Pending ❌</span>
                    @endif
                </td>
                <td>
                    @forelse($ins->transactions as $txn)
                        <div class="border p-1 mb-1 rounded bg-light">
                            {{ $txn->payment_date ?? 'N/A' }} - 
                            ₹{{ $txn->amount_paid ?? 0 }} 
                            ({{ ucfirst($txn->payment_mode ?? 'N/A') }})
                            <form action="{{ route('admin.fees.transactions.destroy', $txn->id) }}" 
                                  method="POST" style="display:inline;">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger ms-2">Delete</button>
                            </form>
                        </div>
                    @empty
                        <span>No Payments</span>
                    @endforelse
                </td>
                <td>
                    {{-- Show add button only if installment not fully paid --}}
                    @if($ins->status != 'paid')
                        <a href="{{ route('admin.fees.transactions.create', $ins->id) }}" 
                           class="btn btn-sm btn-primary">
                            + Add Payment
                        </a>
                    @else
                        <span class="text-success">✔ Completed</span>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center">No Installments Found</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
