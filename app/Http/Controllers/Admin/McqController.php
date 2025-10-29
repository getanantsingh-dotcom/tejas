<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Mcq;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\McqImport;

class McqController extends Controller
{
    // Dashboard + list
    public function index()
    {
        $courses = Course::all();
        $mcqs = Mcq::with('course')->latest()->get();
        return view('admin.mcq.index', compact('courses', 'mcqs'));
    }

    // Show create form (optional, Blade form is in index)
    public function create()
    {
        $courses = Course::all();
        return view('admin.mcq.create', compact('courses'));
    }

    // Store manual MCQ
    public function store(Request $request)
    {
        $request->validate([
            'course_id'      => 'required|exists:courses,id',
            'question'       => 'required',
            'option_a'       => 'required',
            'option_b'       => 'required',
            'option_c'       => 'required',
            'option_d'       => 'required',
            'correct_option' => 'required|in:a,b,c,d',
            'set_number' => 'nullable|string|max:50',  // ✅ validation rule
        ]);

        Mcq::create([
            'course_id'      => $request->course_id,
            'question'       => $request->question,
            'option_a'       => $request->option_a,
            'option_b'       => $request->option_b,
            'option_c'       => $request->option_c,
            'option_d'       => $request->option_d,
            'correct_option' => $request->correct_option,
            'set_number'     => $request->set_number ?? 'Set1', // ✅ default value
        ]);

        return back()->with('success', 'MCQ added successfully.');
    }

    // Import Excel
    public function import(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'file'      => 'required|mimes:xlsx,csv'
        ]);

        Excel::import(new McqImport($request->course_id), $request->file('file'));
        return back()->with('success', 'MCQs imported successfully.');
    }

    // Edit MCQ
    public function edit($id)
    {
        $mcq = Mcq::findOrFail($id);
        $courses = Course::all();
        return view('admin.mcq.edit', compact('mcq', 'courses'));
    }

    // Update MCQ
    public function update(Request $request, $id)
    {
        $request->validate([
            'course_id'      => 'required|exists:courses,id',
            'question'       => 'required',
            'option_a'       => 'required',
            'option_b'       => 'required',
            'option_c'       => 'required',
            'option_d'       => 'required',
            'correct_option' => 'required|in:a,b,c,d',
            'set_number' => 'nullable|string|max:50', // ✅ add validation
        ]);

        $mcq = Mcq::findOrFail($id);
        $mcq->update([
            'course_id'      => $request->course_id,
            'question'       => $request->question,
            'option_a'       => $request->option_a,
            'option_b'       => $request->option_b,
            'option_c'       => $request->option_c,
            'option_d'       => $request->option_d,
            'correct_option' => $request->correct_option,
            'set_number' => $request->set_number ?:'Set1', // ✅ default value
        ]);

        return redirect()->route('admin.mcqs.index')
                        ->with('success', 'MCQ updated successfully.');
    }

    // Delete MCQ
    public function destroy($id)
    {
        $mcq = Mcq::findOrFail($id);
        $mcq->delete();
        return back()->with('success', 'MCQ deleted successfully.');
    }
}
