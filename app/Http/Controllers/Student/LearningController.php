<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\{Course, Subject, Chapter, Topic, StudyMaterial, Enrollment};
use Illuminate\Support\Facades\Auth;

class LearningController extends Controller
{
    // ✅ Show subjects of enrolled course
    public function subjects()
    {
        $student = Auth::user();
        $enrollment = Enrollment::where('student_id', $student->id)->first();

        if (!$enrollment) {
            return redirect()->route('student.dashboard')
                ->with('info', 'You are not enrolled in any course yet.');
        }

        $subjects = Subject::where('course_id', $enrollment->course_id)->get();
        return view('student.materials.subjects', compact('subjects'));
    }

    // ✅ Show chapters of a subject
    public function chapters(Subject $subject)
    {
        $chapters = $subject->chapters()->get();
        return view('student.materials.chapters', compact('subject', 'chapters'));
    }

    // ✅ Show topics of a chapter
    public function topics(Subject $subject, Chapter $chapter)
    {
        $topics = $chapter->topics()->get();
        return view('student.materials.topics', compact('subject', 'chapter', 'topics'));
    }

    // ✅ Show materials of a topic
    public function materials(Subject $subject, Chapter $chapter, Topic $topic)
    {
        $materials = $topic->materials()->get();
        return view('student.materials.materials', compact('subject', 'chapter', 'topic', 'materials'));
    }

    // ✅ Show single material (video/pdf view)
    public function show(StudyMaterial $material)
    {
        return view('student.materials.show', compact('material'));
    }
}
