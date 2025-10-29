<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
   public function index()
{
    $testimonials = \App\Models\Testimonial::with(['admission.course'])->latest()->get();
    return view('admin.testimonials.index', compact('testimonials'));
}


    public function approve($id)
    {
        $testimonial = Testimonial::findOrFail($id);
        $testimonial->update(['status' => 'approved']);
        return back()->with('success', 'Testimonial approved!');
    }

    public function destroy($id)
    {
        Testimonial::findOrFail($id)->delete();
        return back()->with('success', 'Testimonial deleted!');
    }
}
