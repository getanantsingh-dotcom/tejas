<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\FeeTransaction;
use App\Models\FeeInstallment;

class FeeTransactionController extends Controller
{
    // ✅ Show payment form
    public function create($installmentId)
    {
        $installment = FeeInstallment::with('studentFee.admission', 'studentFee.course')
            ->findOrFail($installmentId);

        return view('admin.fees.transactions.create', compact('installment'));
    }

    // ✅ Store new payment
    public function store(Request $request, $installmentId)
    {
        $installment = FeeInstallment::with(['studentFee', 'transactions'])->findOrFail($installmentId);

        $request->validate([
            'amount_paid'  => 'required|numeric|min:1',
            'payment_date' => 'required|date',
            'payment_mode' => 'required|string',
            'remarks'      => 'nullable|string',
        ]);

        $studentFee = $installment->studentFee;

        // ✅ Prevent overpayment
        if ($studentFee->paid_fee + $request->amount_paid > $studentFee->total_fee) {
            return back()->withErrors(['amount_paid' => '❌ Payment exceeds remaining due amount.']);
        }

        // ✅ Save transaction
        FeeTransaction::create([
            'installment_id' => $installment->id,
            'admission_id'   => $studentFee->admission_id,
            'course_id'      => $studentFee->course_id,
            'amount_paid'    => $request->amount_paid,
            'payment_date'   => $request->payment_date,
            'payment_mode'   => $request->payment_mode,
            'remarks'        => $request->remarks,
        ]);

        // ✅ Update installment status based on all payments
        $totalPaidForInstallment = $installment->transactions()->sum('amount_paid') + $request->amount_paid;

        if ($totalPaidForInstallment >= $installment->installment_amount) {
            $installment->status = 'paid';
        } elseif ($totalPaidForInstallment > 0) {
            $installment->status = 'partial';
        } else {
            $installment->status = 'pending';
        }

        $installment->payment_date  = $request->payment_date;
        $installment->payment_mode  = $request->payment_mode;
        $installment->save();

        // ✅ Update student_fee totals
        $studentFee->paid_fee += $request->amount_paid;
        $studentFee->due_fee   = max(0, $studentFee->total_fee - $studentFee->paid_fee);
        $studentFee->save();

        return redirect()
            ->route('admin.fees.student', $studentFee->id)
            ->with('success', '✅ Payment added successfully.');
    }

    // ✅ Delete a wrong payment
    public function destroy($id)
    {
        $transaction = FeeTransaction::findOrFail($id);
        $installment = $transaction->installment;
        $studentFee  = $installment->studentFee;

        // 1️⃣ Delete transaction first
        $amount = $transaction->amount_paid;
        $transaction->delete();

        // 2️⃣ Recalculate installment total paid
        $totalPaidForInstallment = $installment->transactions()->sum('amount_paid');

        if ($totalPaidForInstallment >= $installment->installment_amount) {
            $installment->status = 'paid';
        } elseif ($totalPaidForInstallment > 0) {
            $installment->status = 'partial';
        } else {
            $installment->status = 'pending';
        }

        $installment->payment_date  = $totalPaidForInstallment > 0 ? now() : null;
        $installment->payment_mode  = $totalPaidForInstallment > 0 ? $installment->payment_mode : null;
        $installment->save();

        // 3️⃣ Update student_fee totals
        $studentFee->paid_fee -= $amount;
        $studentFee->due_fee   = max(0, $studentFee->total_fee - $studentFee->paid_fee);
        $studentFee->save();

        return redirect()
            ->route('admin.fees.student', $studentFee->id)
            ->with('success', '✅ Transaction deleted successfully.');
    }
}
