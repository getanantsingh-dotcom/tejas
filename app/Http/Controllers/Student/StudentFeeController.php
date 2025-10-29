<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\StudentFee; // StudentFee model
use Illuminate\Support\Facades\Auth;

class StudentFeeController extends Controller
{
    // Student dashboard: pending / paid / total fees summary
    public function dashboard()
    {
        $studentId = Auth::id(); // logged-in student ID
        $pendingFees = StudentFee::where('student_id', $studentId)
                        ->where('status', 'pending')
                        ->sum('amount');
        $paidFees = StudentFee::where('student_id', $studentId)
                        ->where('status', 'paid')
                        ->sum('amount');
        $totalFees = StudentFee::where('student_id', $studentId)
                        ->sum('amount');

        return view('student.fees.dashboard', compact('pendingFees','paidFees','totalFees'));
    }

    // Show all installments & payments for student
    public function history()
    {
        $studentId = Auth::id(); // logged-in student ID

        // Fetch all fee records for this student, including installments & course
        $fees = StudentFee::with(['installments', 'course'])
                    ->where('student_id', $studentId)
                    ->get();

        return view('student.fees.history', compact('fees')); // $fees Blade में pass
    }

    // Show / Download fee slip
    public function slip($id)
    {
        $studentId = Auth::id();

        $fee = StudentFee::with(['installments', 'course'])
                ->where('student_id', $studentId)
                ->findOrFail($id);

        return view('student.fees.slip', compact('fee'));
    }
}
