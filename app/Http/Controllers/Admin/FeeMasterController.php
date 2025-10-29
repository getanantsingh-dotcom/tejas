<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\FeeMaster;
use App\Models\Course;
use App\Models\StudentFee;
use App\Models\Admission;
use App\Models\FeeInstallment;

class FeeMasterController extends Controller
{
    // Show all course fee structures
    public function index()
    {
        $fees = FeeMaster::with('course')->get();
        return view('admin.fees.index', compact('fees'));
    }

    // Show form to add new course fee
    public function create()
    {
        $courses = Course::all();
        return view('admin.fees.create', compact('courses'));
    }

    // Save new course fee structure + auto-create StudentFee + Installments
    public function store(Request $request)
    {
        $request->validate([
            'course_id'        => 'required|exists:courses,id',
            'total_fee'        => 'required|numeric|min:0',
            'installment_type' => 'required|string|in:monthly,quarterly,yearly',
            'discount'         => 'nullable|numeric|min:0',
            'remarks'          => 'nullable|string',
        ]);

        // 1️⃣ Create FeeMaster
        $feeMaster = FeeMaster::create([
            'course_id'        => $request->course_id,
            'total_fee'        => $request->total_fee,
            'installment_type' => $request->installment_type,
            'discount'         => $request->discount ?? 0,
            'remarks'          => $request->remarks ?? null,
        ]);

        // 2️⃣ Auto-create StudentFee ONLY for students of this course
        $students = Admission::where('course_id', $feeMaster->course_id)->get();

        foreach ($students as $student) {
            // ⚡ Prevent duplicate StudentFee
            $existing = StudentFee::where('admission_id', $student->id)
                ->where('course_id', $feeMaster->course_id)
                ->first();

            if ($existing) {
                continue; // skip if already exists
            }

            $studentFee = StudentFee::create([
                'admission_id' => $student->id,
                'course_id'    => $feeMaster->course_id,
                'total_fee'    => $feeMaster->total_fee,
                'discount'     => $feeMaster->discount ?? 0,
                'paid_fee'     => 0,
                'due_fee'      => $feeMaster->total_fee,
                'remarks'      => $feeMaster->remarks,
            ]);

            // 3️⃣ Create Installments
            $installmentCount = 0;

            if ($feeMaster->installment_type === 'monthly') {
                $installmentCount = 3;
            } elseif ($feeMaster->installment_type === 'quarterly') {
                $installmentCount = 4;
            } elseif ($feeMaster->installment_type === 'yearly') {
                $installmentCount = 1;
            }

            if ($installmentCount > 0) {
                $installmentAmount = $studentFee->total_fee / $installmentCount;

                for ($i = 1; $i <= $installmentCount; $i++) {
                    FeeInstallment::create([
                        'student_fee_id'     => $studentFee->id,
                        'installment_no'     => $i,
                        'installment_amount' => $installmentAmount,
                        'due_date'           => now()->addMonths($i),
                        'status'             => 'pending',
                    ]);
                }
            }
        }

        return redirect()
            ->route('admin.fees.index')
            ->with('success', 'Fee structure saved successfully, StudentFee and Installments created.');
    }

    // Show form to edit existing fee
    public function edit($id)
    {
        $fee = FeeMaster::findOrFail($id);
        $courses = Course::all();
        return view('admin.fees.edit', compact('fee', 'courses'));
    }

    // Update existing fee structure
    public function update(Request $request, $id)
    {
        $request->validate([
            'course_id'        => 'required|exists:courses,id',
            'total_fee'        => 'required|numeric|min:0',
            'installment_type' => 'required|string|in:monthly,quarterly,yearly',
            'discount'         => 'nullable|numeric|min:0',
            'remarks'          => 'nullable|string',
        ]);

        $fee = FeeMaster::findOrFail($id);
        $fee->update([
            'course_id'        => $request->course_id,
            'total_fee'        => $request->total_fee,
            'installment_type' => $request->installment_type,
            'discount'         => $request->discount ?? 0,
            'remarks'          => $request->remarks ?? null,
        ]);

        return redirect()
            ->route('admin.fees.index')
            ->with('success', 'Fee structure updated successfully.');
    }

    // Delete a fee structure
    public function destroy($id)
    {
        $fee = FeeMaster::findOrFail($id);
        $fee->delete();

        return redirect()
            ->route('admin.fees.index')
            ->with('success', 'Fee structure deleted successfully.');
    }

    // Show fee details of a specific course
    public function courseFees($feeMasterId)
    {
        $fee = FeeMaster::with('course')->findOrFail($feeMasterId);
        $courseId = $fee->course_id;

        $studentFees = StudentFee::with('admission', 'installments')
            ->where('course_id', $courseId)
            ->get();

        return view('admin.fees.course', compact('fee', 'studentFees'));
    }

    // Generate reports
    public function reports()
    {
        $fees = FeeMaster::with('course')->get();
        return view('admin.fees.reports', compact('fees'));
    }
}
