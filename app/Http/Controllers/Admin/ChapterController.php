<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ChapterRequest;
use App\Models\{Chapter, Subject, Course};
use Illuminate\Http\Request;

class ChapterController extends Controller
{
    /**
     * Chapter List
     */
    public function index(Request $request)
    {
        $subjectId = $request->get('subject_id');
        $subject   = null;

        if ($subjectId) {
            $subject = Subject::findOrFail($subjectId);
            $chapters = Chapter::where('subject_id', $subjectId)
                               ->with('subject.course')
                               ->orderBy('position')
                               ->paginate(20);
        } else {
            $chapters = Chapter::with('subject.course')
                               ->orderBy('subject_id')
                               ->orderBy('position')
                               ->paginate(20);
        }

        return view('admin.chapters.index', compact('chapters', 'subject'));
    }

    /**
     * Create Chapter Form
     */
    public function create(Request $request)
    {
        $prefillSubjectId = $request->get('subject_id');
        $prefillCourseId  = $request->get('course_id');

        if ($prefillSubjectId && !$prefillCourseId) {
            $sub = Subject::select('id','course_id')->find($prefillSubjectId);
            if ($sub) {
                $prefillCourseId = $sub->course_id;
            }
        }

        // अब courses पास करेंगे
        $courses = Course::orderBy('name')->get();

        return view('admin.chapters.create', compact('courses','prefillCourseId','prefillSubjectId'));
    }

    /**
     * Store Chapter
     */
    public function store(ChapterRequest $request)
    {
        Chapter::create($request->validated());

        return redirect()->route('admin.chapters.index', ['subject_id' => $request->subject_id])
                         ->with('success', 'Chapter created');
    }

    /**
     * Edit Chapter
     */
    public function edit(Chapter $chapter)
    {
        $courses = Course::orderBy('name')->get();

        return view('admin.chapters.edit', compact('chapter','courses'));
    }

    /**
     * Update Chapter
     */
    public function update(ChapterRequest $request, Chapter $chapter)
    {
        $chapter->update($request->validated());

        return redirect()->route('admin.chapters.index', ['subject_id' => $chapter->subject_id])
                         ->with('success', 'Chapter updated');
    }

    /**
     * Delete Chapter
     */
    public function destroy(Chapter $chapter)
    {
        $subjectId = $chapter->subject_id;
        $chapter->delete();

        return redirect()->route('admin.chapters.index', ['subject_id' => $subjectId])
                         ->with('success', 'Chapter deleted');
    }

    /**
     * AJAX → Get Subjects by Course
     */
    public function getSubjects($course_id)
    {
        $subjects = Subject::where('course_id', $course_id)
                           ->orderBy('subject_name')
                           ->get(['id','subject_name']);

        return response()->json($subjects);
    }
}
