<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Testimonial;
use Illuminate\Support\Facades\Auth;

class TestimonialController extends Controller
{
    public function index()
    {
        $admissionId = Auth::user()->admission->id;
        $testimonial = Testimonial::where('admission_id', $admissionId)->first();
        return view('student.testimonial', compact('testimonial'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'feedback' => 'required|string|max:1000',
            'rating' => 'required|integer|min:1|max:5',
        ]);

        $admissionId = Auth::user()->admission->id;

        // replace old testimonial
        $testimonial = Testimonial::updateOrCreate(
            ['admission_id' => $admissionId],
            [
                'feedback' => $request->feedback,
                'rating' => $request->rating,
                'status' => 'pending',
            ]
        );

        return back()->with('success', 'Your feedback has been submitted for review!');
    }
}
