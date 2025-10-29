<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inquiry;
use Illuminate\Support\Facades\Auth;
use App\Models\Admission;


class DashboardController extends Controller
{
    // ✅ Dashboard view
    public function index()
    {
        return view('dashboard');
    }

    // ✅ Show all inquiries
    public function inquiries()
    {
        $inquiries = Inquiry::all();
        return view('dashboard.inquiries', compact('inquiries'));
    }

    // ✅ Delete inquiry
    public function deleteInquiry($id)
    {
        Inquiry::destroy($id);
        return redirect()->route('dashboard.inquiries')->with('success', 'Inquiry deleted successfully.');
    }

    // ✅ Show edit inquiry form
    public function editInquiry($id)
    {
        $inquiry = Inquiry::findOrFail($id);
        return view('dashboard.edit-inquiry', compact('inquiry'));
    }

    // ✅ Update inquiry
    public function updateInquiry(Request $request, $id)
    {
        $request->validate([
            'course_id'     => 'required',
            'student_name'  => 'required|string',
            'father_name'   => 'required|string',
            'contact'       => 'required|string',
            'gender'        => 'required|string',
            'qualification' => 'required|string',
            'address'       => 'required|string',
        ]);

        $inquiry = Inquiry::findOrFail($id);

        $inquiry->update([
            'course_id'     => $request->course_id,
            'student_name'  => $request->student_name,
            'father_name'   => $request->father_name,
            'contact'       => $request->contact,
            'gender'        => $request->gender,
            'qualification' => $request->qualification,
            'address'       => $request->address,
        ]);

        return redirect()->route('dashboard.inquiries')->with('success', 'Inquiry updated successfully.');
    }

    public function studentDashboard()
{
    $admissions = Admission::where('user_id', auth()->id())->get();
    return view('admission.student.stuashboard', compact('admissions'));
}


}
