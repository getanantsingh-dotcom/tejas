<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\StudyMaterial;
use App\Models\Enrollment;
use Illuminate\Support\Facades\Auth;

class MaterialController extends Controller
{
    public function index()
    {
        $student = Auth::user();

        // Get student enrollment
        $enrollment = Enrollment::where('student_id', $student->id)->first();
        if (!$enrollment) {
            return redirect()->route('student.dashboard')
                ->with('info', 'You are not enrolled in any course yet.');
        }

        // Get all materials via relational chain
        $materials = StudyMaterial::whereHas('topic.chapter.subject', function($q) use ($enrollment) {
            $q->where('course_id', $enrollment->course_id);
        })->get();

        return view('student.materials.index', compact('materials'));
    }

    public function show(StudyMaterial $material)
    {
        $student = Auth::user();
        $enrollment = Enrollment::where('student_id', $student->id)->first();

        // Verify student can access this material
        if (!$enrollment || $material->topic->chapter->subject->course_id !== $enrollment->course_id) {
            abort(403, 'Unauthorized access.');
        }

        return view('student.materials.show', compact('material'));
    }
}
