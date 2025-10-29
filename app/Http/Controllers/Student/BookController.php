<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\{Book, Enrollment};
use Illuminate\Support\Facades\Auth;

class BookController extends Controller
{
    /**
     * Show all published books for the logged-in student's course.
     */
    public function index()
    {
        $student = Auth::user();

        // ✅ Step 1: course_id lo (auth user ke table se)
        $courseId = $student->course_id;

        // Agar user table me course_id nahi hai, to enrollment fallback
        if (!$courseId) {
            $enrollment = Enrollment::where('student_id', $student->id)->first();
            $courseId = $enrollment ? $enrollment->course_id : null;
        }

        // ✅ Step 2: agar course_id nahi mila
        if (!$courseId) {
            return view('student.books.index', [
                'books' => collect(),
                'error' => 'You are not assigned to any course yet.',
            ]);
        }

        // ✅ Step 3: filter books for that course
        $books = Book::where('course_id', $courseId)
                     ->where('status', 'published')
                     ->get();

        return view('student.books.index', compact('books'));
    }

    /**
     * Show a single book (only if it belongs to the student's course).
     */
    public function show(Book $book)
    {
        $student = Auth::user();

        // ✅ Step 1: student ka course_id lo
        $courseId = $student->course_id;

        if (!$courseId) {
            $enrollment = Enrollment::where('student_id', $student->id)->first();
            $courseId = $enrollment ? $enrollment->course_id : null;
        }

        // ✅ Step 2: check access permission
        if ($book->course_id !== $courseId || $book->status !== 'published') {
            abort(403, 'Unauthorized access');
        }

        // ✅ Step 3: show the book
        return view('books.show', compact('book'));
    }
}
