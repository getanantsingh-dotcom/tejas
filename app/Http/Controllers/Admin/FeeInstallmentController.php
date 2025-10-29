<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\FeeInstallment;
use App\Models\StudentFee;

class FeeInstallmentController extends Controller
{
    /**
     * Store a newly created installment.
     */
    public function store(Request $request, $studentId)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0',
            'due_date' => 'required|date',
        ]);

        $studentFee = StudentFee::where('admission_id', $studentId)->firstOrFail();

        FeeInstallment::create([
            'student_fee_id' => $studentFee->id,
            'installment_no' => $studentFee->installments()->count() + 1,
            'installment_amount' => $request->amount,
            'due_date' => $request->due_date,
            'status' => 'Pending',
        ]);

        return redirect()->back()->with('success', 'Installment added successfully!');
    }

    /**
     * Update installment details.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'installment_amount' => 'required|numeric|min:0',
            'due_date' => 'required|date',
            'status' => 'required|in:Pending,Paid,Overdue',
        ]);

        $installment = FeeInstallment::findOrFail($id);

        $installment->update([
            'installment_amount' => $request->installment_amount,
            'due_date' => $request->due_date,
            'status' => $request->status,
        ]);

        return redirect()->back()->with('success', 'Installment updated successfully!');
    }

    /**
     * Delete installment.
     */
    public function destroy($id)
    {
        $installment = FeeInstallment::findOrFail($id);
        $installment->delete();

        return redirect()->back()->with('success', 'Installment deleted successfully!');
    }
}
