<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Inquiry;

class InquiryController extends Controller
{
    // Inquiry Form Show
    public function create()
    {
        $courses = Course::all();
        return view('inquiry', compact('courses'));
    }

    // Inquiry Save
    public function store(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'student_name' => 'required|string|max:255',
            'father_name' => 'required|string|max:255',
            'contact' => 'required|string|max:15',
            'gender' => 'required|string',
            'qualification' => 'required|string|max:255',
            'address' => 'required|string|max:500',
        ]);

        Inquiry::create($request->all());

        return redirect()->back()->with('success', '✅ Inquiry submitted successfully!');
    }

    // Inquiry Edit Form
    public function edit($id)
    {
        $inquiry = Inquiry::findOrFail($id);
        $courses = Course::all(); // dropdown के लिए सारे courses
        return view('inquiries.edit', compact('inquiry', 'courses'));
    }

    // Inquiry Update
    public function update(Request $request, $id)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'student_name' => 'required|string|max:255',
            'father_name' => 'required|string|max:255',
            'contact' => 'required|string|max:15',
            'gender' => 'required|string',
            'qualification' => 'required|string|max:255',
            'address' => 'required|string|max:500',
        ]);

        $inquiry = Inquiry::findOrFail($id);
        $inquiry->update($request->all());

        return redirect()->route('dashboard.inquiries')
                         ->with('success', '✅ Inquiry updated successfully!');
    }
}
