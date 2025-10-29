<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admission;

class StudentController extends Controller
{
    // Dashboard method
    public function dashboard()
    {
        $admissions = Admission::where('user_id', auth()->id())->get();
        return view('admission.student.stuashboard', compact('admissions'));
    }

    // View Admission Detail (Review)
    public function view($id)
    {
        $admission = Admission::findOrFail($id);
        return view('admission.student.stdview', compact('admission'));
    }

    // Existing methods same rahenge...

// 👇 बस ये नया method add karo
public function idCard()
{
    $student = Admission::with('course')
        ->where('user_id', auth()->id())
        ->firstOrFail();

    return view('student.idcard', compact('student'));
}

}
