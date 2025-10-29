<?php
namespace App\Http\Middleware;

use App\Models\{Course, Subject, Chapter, Topic, StudyMaterial, Enrollment};
use Closure;
use Illuminate\Http\Request;

class EnsureEnrolled
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        if (!$user) abort(401);

        // Admins bypass
        if ($user->isAdmin()) return $next($request);

        $course = $this->resolveCourseFromRoute($request);
        if (!$course) abort(404, 'Course not found');

        $enrolled = Enrollment::where('student_id', $user->id)
            ->where('course_id', $course->id)
            ->exists();

        if (!$enrolled) abort(403, 'Not enrolled in this course.');

        return $next($request);
    }

    private function resolveCourseFromRoute(Request $request): ?Course
    {
        // If route has {course}
        $c = $request->route('course');
        if ($c instanceof Course) return $c;
        if (is_numeric($c)) return Course::find($c);

        // If route has {subject}
        $s = $request->route('subject');
        if ($s instanceof Subject) return $s->course;
        if (is_numeric($s)) { $s = Subject::find($s); return $s?->course; }

        // If route has {chapter}
        $ch = $request->route('chapter');
        if ($ch instanceof Chapter) return $ch->subject->course;
        if (is_numeric($ch)) { $ch = Chapter::find($ch); return $ch?->subject?->course; }

        // If route has {topic}
        $t = $request->route('topic');
        if ($t instanceof Topic) return $t->chapter->subject->course;
        if (is_numeric($t)) { $t = Topic::find($t); return $t?->chapter?->subject?->course; }

        // If route has {material}
        $m = $request->route('material');
        if ($m instanceof StudyMaterial) return $m->topic->chapter->subject->course;
        if (is_numeric($m)) { $m = StudyMaterial::find($m); return $m?->topic?->chapter?->subject?->course; }

        return null;
    }
}
