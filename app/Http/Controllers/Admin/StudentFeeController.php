<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudentFee;

class StudentFeeController extends Controller
{
    public function studentFees($studentFeeId)
    {
        $fee = StudentFee::with([
            'admission',
            'course',
            'installments.transactions'
        ])->findOrFail($studentFeeId);

        return view('admin.fees.student', compact('fee'));
    }
}
