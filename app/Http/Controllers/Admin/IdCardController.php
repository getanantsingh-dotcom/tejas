<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admission;
use App\Models\Course;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class IdCardController extends Controller
{
    public function index(Request $request)
    {
        $query = Admission::with('course');

        if ($request->filled('course_id')) {
            $query->where('course_id', $request->course_id);
        }

        if ($request->filled('student_name')) {
            $query->where('student_name', 'like', '%'.$request->student_name.'%');
        }

        $students = $query->orderByDesc('id')->paginate(12)->withQueryString();
        $courses  = Course::orderBy('name')->get();

        return view('admin.idcards.index', compact('students','courses'));
    }

    public function show($id)
    {
        $student = Admission::with('course')->findOrFail($id);
        return view('admin.idcards.show', compact('student'));
    }
    public function showMultiple(Request $request)
{
    $ids = $request->input('selected_ids', []);

    if (empty($ids)) {
        return redirect()->route('admin.idcards.index')->with('error', 'Please select at least one student.');
    }

    $students = \App\Models\Admission::with('course')->whereIn('id', $ids)->get();

    return view('admin.idcards.show-multiple', compact('students'));
}


public function downloadMultiplePdf(Request $request)
{
    $ids = $request->input('selected_ids', []);

    if (empty($ids)) {
        return redirect()->route('admin.idcards.index')->with('error', 'Please select at least one student.');
    }

    $students = \App\Models\Admission::with('course')->whereIn('id', $ids)->get();

    // Letter/A4 page, portrait mode
    $pdf = Pdf::loadView('admin.idcards.show-multiple-pdf', compact('students'))
              ->setPaper('a4', 'portrait');  

    $filename = 'Tejas_IDCards_'.now()->format('Ymd_His').'.pdf';
    return $pdf->download($filename);
}


}
