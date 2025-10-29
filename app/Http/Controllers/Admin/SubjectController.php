<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Subject, Course};
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    /**
     * Show subjects list
     */
    public function index()
    {
        $subjects = Subject::with('course')
            ->orderBy('course_id')
            ->orderBy('id', 'asc')
            ->paginate(20);

        return view('admin.subjects.index', compact('subjects'));
    }

    /**
     * Show create form
     */
  public function create()
{
    

    $courses = \App\Models\Course::orderBy('id')->get(); // ✅ data लाना
    
    return view('admin.subjects.create', compact('courses')); // ✅ plural 'courses'
}


    /**
     * Store subject
     */
    public function store(Request $request)
    {
        $request->validate([
            'course_id'    => 'required|exists:courses,id',
            'subject_name' => 'required|string|max:255',
            'description'  => 'nullable|string',
        ]);

        Subject::create($request->only(['course_id','subject_name','description']));

        return redirect()->route('admin.subjects.index')
            ->with('success','✅ Subject created successfully');
    }

    /**
     * Show edit form
     */
    public function edit(Subject $subject)
    {
        $courses = Course::orderBy('id')->get();
        return view('admin.subjects.edit', compact('subject','courses'));
    }

    /**
     * Update subject
     */
    public function update(Request $request, Subject $subject)
    {
        $request->validate([
            'course_id'    => 'required|exists:courses,id',
            'subject_name' => 'required|string|max:255',
            'description'  => 'nullable|string',
        ]);

        $subject->update($request->only(['course_id','subject_name','description']));

        return redirect()->route('admin.subjects.index')
            ->with('success','✅ Subject updated successfully');
    }

    /**
     * Delete subject
     */
    public function destroy(Subject $subject)
    {
        $subject->delete();

        return back()->with('success','🗑️ Subject deleted successfully');
    }
}
