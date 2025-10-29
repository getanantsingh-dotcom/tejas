<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{StudyMaterial, Topic, Course};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class StudyMaterialController extends Controller
{
    /**
     * List materials (admin panel)
     */
    public function index(Request $request)
    {
        $q = $request->query('q');

        $materials = StudyMaterial::with(['topic.chapter.subject.course'])
            ->when($q, function ($qBuilder, $q) {
                $qBuilder->where(function ($sub) use ($q) {
                    $sub->where('title', 'like', "%{$q}%")
                        ->orWhere('file_url', 'like', "%{$q}%")
                        ->orWhere('pdf_file', 'like', "%{$q}%");
                });
            })
            ->orderBy('position', 'asc')
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.materials.index', compact('materials', 'q'));
    }

    /**
     * Create form
     */
    public function create()
    {
        $topics = Topic::with('chapter.subject.course')->orderBy('id')->get();
        $courses = Course::orderBy('name')->get();

        return view('admin.materials.create', compact('topics','courses'));
    }

    /**
     * Store new material
     */
    public function store(Request $request)
    {
        $request->validate([
            'course_id' => ['nullable','exists:courses,id'],
            'topic_id' => ['required','exists:topics,id'],
            'material_type' => ['nullable', Rule::in(['pdf','video'])],
            'title' => ['required','string','max:255'],
            'file_url' => ['required','url'],
            'pdf_file' => ['nullable','file','mimes:pdf','max:20480','required_without:file_url'],
            'description' => ['nullable','string'],
            'visibility' => ['nullable', Rule::in(['draft','published','archived'])],
            'is_preview' => ['nullable','boolean'],
            'position' => ['nullable','integer'],
            'duration_seconds' => ['nullable','integer','min:0'],
        ]);

        $data = $request->only([
            'course_id','topic_id','title','file_url','description','visibility','position','duration_seconds'
        ]);

        // determine material_type dynamically
        if ($request->filled('material_type')) {
            $data['material_type'] = $request->material_type;
        } else {
            if ($request->hasFile('pdf_file')) $data['material_type'] = 'pdf';
            elseif ($request->filled('file_url')) $data['material_type'] = 'video';
        }

        $data['is_preview'] = $request->boolean('is_preview', false);
        $data['visibility'] = $request->input('visibility', 'published');
        $data['position'] = $request->input('position', 0);

        // Upload PDF if provided
        if ($request->hasFile('pdf_file')) {
            $data['pdf_file'] = $request->file('pdf_file')->store('courses/materials/pdfs', 'public');
        } else {
            $data['pdf_file'] = null;
        }

        StudyMaterial::create($data);

        return redirect()->route('admin.materials.index')
            ->with('success', 'Study material created successfully.');
    }

    /**
     * Edit form
     */
    public function edit(StudyMaterial $material)
    {
        $topics = Topic::with('chapter.subject.course')->orderBy('id')->get();
        $courses = Course::orderBy('name')->get();
        return view('admin.materials.edit', compact('material','topics','courses'));
    }

    /**
     * Update
     */
    public function update(Request $request, StudyMaterial $material)
    {
        $request->validate([
            'course_id' => ['nullable','exists:courses,id'],
            'topic_id' => ['required','exists:topics,id'],
            'material_type' => ['nullable', Rule::in(['pdf','video'])],
            'title' => ['required','string','max:255'],
            'file_url' => ['nullable','url','required_without:pdf_file'],
            'pdf_file' => ['nullable','file','mimes:pdf','max:20480','required_without:file_url'],
            'description' => ['nullable','string'],
            'visibility' => ['nullable', Rule::in(['draft','published','archived'])],
            'is_preview' => ['nullable','boolean'],
            'position' => ['nullable','integer'],
            'duration_seconds' => ['nullable','integer','min:0'],
        ]);

        $data = $request->only([
            'course_id','topic_id','title','file_url','description','visibility','position','duration_seconds'
        ]);

        if ($request->filled('material_type')) {
            $data['material_type'] = $request->material_type;
        } else {
            if ($request->hasFile('pdf_file')) $data['material_type'] = 'pdf';
            elseif ($request->filled('file_url')) $data['material_type'] = 'video';
        }

        $data['is_preview'] = $request->boolean('is_preview', $material->is_preview);

        // Replace PDF if a new one uploaded
        if ($request->hasFile('pdf_file')) {
            if ($material->pdf_file && Storage::disk('public')->exists($material->pdf_file)) {
                Storage::disk('public')->delete($material->pdf_file);
            }
            $data['pdf_file'] = $request->file('pdf_file')->store('courses/materials/pdfs', 'public');
        }

        $material->update($data);

        return redirect()->route('admin.materials.index')
            ->with('success', 'Study material updated successfully.');
    }

    /**
     * Destroy
     */
    public function destroy(StudyMaterial $material)
    {
        if ($material->pdf_file && Storage::disk('public')->exists($material->pdf_file)) {
            Storage::disk('public')->delete($material->pdf_file);
        }

        $material->delete();

        return redirect()->route('admin.materials.index')
            ->with('success', 'Study material deleted.');
    }
}
