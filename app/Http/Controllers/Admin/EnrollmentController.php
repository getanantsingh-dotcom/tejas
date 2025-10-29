<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\EnrollmentRequest;
use App\Models\{Enrollment, User, Course};
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class EnrollmentController extends Controller
{
    public function index()
    {
        $enrollments = Enrollment::with(['user','course'])->latest()->paginate(20);
        $students = User::where('role','student')->orderBy('name')->get();
        $courses  = Course::orderBy('id')->get();
        return view('admin.enrollments.index', compact('enrollments','students','courses'));
    }

    public function store(EnrollmentRequest $request)
    {
        $exists = Enrollment::where('student_id',$request->student_id)
            ->where('course_id',$request->course_id)->exists();

        if ($exists) {
            throw ValidationException::withMessages(['student_id' => 'Already enrolled.']);
        }

        Enrollment::create($request->validated());
        return back()->with('success','Enrollment added');
    }

    public function destroy(Enrollment $enrollment)
    {
        $enrollment->delete();
        return back()->with('success','Enrollment removed');
    }
}
