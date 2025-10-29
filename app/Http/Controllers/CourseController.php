<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CourseController extends Controller
{
    // 📋 List (with search + filter)
    public function index(Request $request)
    {
        $query = Course::query();

        if ($request->filled('q')) {
            $q = trim($request->q);
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('slug', 'like', "%{$q}%")
                    ->orWhere('short_desc', 'like', "%{$q}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $courses = $query->latest('id')->paginate(10)->withQueryString();

        return view('admin.courses.index', compact('courses'));
    }

    // ➕ Create form
    public function create()
    {
        return view('admin.courses.create');
    }

    // 💾 Store
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'               => 'required|string|max:255',
            'duration'           => 'nullable|string|max:100',
            'short_desc'         => 'nullable|string',
            'long_desc'          => 'nullable|string',
            'price'              => 'nullable|numeric',
            'offer_price'        => 'nullable|numeric',
            'is_featured'        => 'nullable|boolean',
            'emi_available'      => 'nullable|boolean',
            'status'             => 'nullable|string|max:50',
            'thumbnail'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'banner_image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'certificate_image'  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        foreach (['thumbnail' => 'courses/thumbs', 'banner_image' => 'courses/banners', 'certificate_image' => 'courses/certificates'] as $field => $folder) {
            if ($request->hasFile($field)) {
                $ext  = $request->file($field)->getClientOriginalExtension();
                $name = Str::random(40) . '.' . $ext;
                $validated[$field] = $request->file($field)->storeAs($folder, $name, 'public');
            }
        }

        Course::create($validated);

        return redirect()->route('admin.courses.index')
                         ->with('success', 'Course added successfully!');
    }

    // ✏️ Edit
    public function edit($id)
    {
        $course = Course::findOrFail($id);
        return view('admin.courses.edit', compact('course'));
    }

    // 🔄 Update
    public function update(Request $request, $id)
    {
        $course = Course::findOrFail($id);

        $validated = $request->validate([
            'name'               => 'required|string|max:255',
            'duration'           => 'nullable|string|max:100',
            'short_desc'         => 'nullable|string',
            'long_desc'          => 'nullable|string',
            'price'              => 'nullable|numeric',
            'offer_price'        => 'nullable|numeric',
            'is_featured'        => 'nullable|boolean',
            'emi_available'      => 'nullable|boolean',
            'status'             => 'nullable|string|max:50',
            'thumbnail'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'banner_image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'certificate_image'  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        foreach (['thumbnail' => 'courses/thumbs', 'banner_image' => 'courses/banners', 'certificate_image' => 'courses/certificates'] as $field => $folder) {
            if ($request->hasFile($field)) {
                if ($course->$field && Storage::disk('public')->exists($course->$field)) {
                    Storage::disk('public')->delete($course->$field);
                }
                $ext  = $request->file($field)->getClientOriginalExtension();
                $name = Str::random(40) . '.' . $ext;
                $validated[$field] = $request->file($field)->storeAs($folder, $name, 'public');
            }
        }

        $course->update($validated);

        return redirect()->route('admin.courses.index')
                         ->with('success', 'Course updated successfully!');
    }

    // 🗑️ Delete
    public function destroy($id)
    {
        $course = Course::findOrFail($id);

        foreach (['thumbnail', 'banner_image', 'certificate_image'] as $col) {
            if ($course->$col && Storage::disk('public')->exists($course->$col)) {
                Storage::disk('public')->delete($course->$col);
            }
        }

        $course->delete();

        return redirect()->route('admin.courses.index')
                         ->with('success', 'Course deleted successfully!');
    }

    // 🌐 Landing Page: Show Course + Preview Materials + Curriculum
    public function show(Course $course)
    {
        // Eager load curriculum + topic-wise preview materials
        $course = Course::with([
            'subjects.chapters.topics.previewMaterials', // preview materials nested
            'instructors',
            'faqs',
            'upcomingBatches'
        ])->where('slug', $course->slug)->firstOrFail();

        // Top section: free preview materials (limit 6)
        $previewMaterials = $course->studyMaterials()
            ->where('visibility','published')
            ->where('is_preview',true)
            ->orderBy('position')
            ->limit(6)
            ->get();

        return view('courses.show', compact('course','previewMaterials'));
    }
}
