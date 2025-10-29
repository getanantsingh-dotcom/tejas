<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Mcq;
use App\Models\StudentMcqAnswer;
use Illuminate\Http\Request;

class McqController extends Controller
{
    /**
     * 🧩 Step 1: Show all available MCQ Topics (derived from set_number)
     */
    public function mcqMain()
    {
        $course = auth()->user()->course;

        if (!$course) {
            $topics = collect();
        } else {
            // Unique set_numbers (as topics)
            $topics = Mcq::where('course_id', $course->id)
                ->select('set_number')
                ->groupBy('set_number')
                ->orderBy('set_number', 'asc')
                ->get();
        }

        return view('student.mcq.main', compact('topics'));
    }

    /**
     * 🧩 Step 2: Start selected topic test (MCQ set)
     */
    public function startMcq($setNumber)
    {
        $course = auth()->user()->course;

        if (!$course) {
            $sets = collect();
        } else {
            $mcqs = Mcq::where('course_id', $course->id)
                ->where('set_number', $setNumber)
                ->orderBy('id')
                ->get();

            if ($mcqs->isEmpty()) {
                return redirect()->route('student.mcq.main')
                    ->with('info', 'इस सेट के लिए अभी कोई प्रश्न उपलब्ध नहीं हैं।');
            }

            // Wrap it in a collection (same structure as multi-set view)
            $sets = collect([$setNumber => $mcqs]);
        }

        return view('student.mcq.index', compact('course', 'sets', 'setNumber'));
    }

    /**
     * 🧩 Step 3: Submit entire MCQ set and show results
     */
    public function submitSet(Request $request, $course)
    {
        $student = auth()->user();
        if (!$student) {
            return redirect()->route('student.mcq.main')
                ->with('error', 'Student not authenticated.');
        }

        // Answers array (may be empty if user didn’t attempt anything)
        $answers = $request->input('answers', []);
        $setNumber = $request->input('set_number');

        // Fetch all MCQs of this set — even if not attempted
        $allMcqs = Mcq::where('course_id', $course)
            ->where('set_number', $setNumber)
            ->orderBy('id')
            ->get();

        $resultData = [];

        foreach ($allMcqs as $mcq) {
            $selected = $answers[$mcq->id] ?? null;
            $correct = $mcq->correct_option;

            // If not answered, mark incorrect = 0
            $isCorrect = ($selected && strtolower(trim($selected)) === strtolower(trim($correct))) ? 1 : 0;

            // Save record (with safe fallback for NULL)
            $record = StudentMcqAnswer::firstOrNew([
                'user_id' => $student->id,
                'mcq_id'  => $mcq->id,
            ]);

            // ✅ FIX: prevent null save in selected_option
            $record->selected_option = $selected ?? 'none';
            $record->is_correct = $isCorrect;
            $record->save();

            // Push data for result view
            $resultData[] = [
                'mcq' => $mcq,
                'selected_option' => $selected ?? 'none',
                'is_correct' => $isCorrect,
                'correct_answer' => $correct,
            ];
        }

        return view('student.mcq.result', [
            'results' => $resultData,
        ]);
    }
}
