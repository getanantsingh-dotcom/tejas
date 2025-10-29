@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>Add Study Material</h3>

    @if($errors->any())
        <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif

    <form action="{{ route('admin.materials.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Course (optional)</label>
                <select name="course_id" class="form-select">
                    <option value="">-- Select Course (optional) --</option>
                    @foreach($courses as $c)
                        <option value="{{ $c->id }}" @selected(old('course_id') == $c->id)>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-8">
                <label class="form-label">Topic <span class="text-danger">*</span></label>
                <select name="topic_id" class="form-select" required>
                    <option value="">-- Choose Topic --</option>
                    @foreach($topics as $t)
                        @php
                            $courseName = optional($t->chapter->subject->course)->name;
                            $subjectName = optional($t->chapter->subject)->subject_name;
                            $chapterName = optional($t->chapter)->chapter_name;
                            $label = trim("{$courseName} / {$subjectName} / {$chapterName} / {$t->topic_name}", " / ");
                        @endphp
                        <option value="{{ $t->id }}" @selected(old('topic_id') == $t->id)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label">Title *</label>
                <input name="title" class="form-control" value="{{ old('title') }}" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Type</label>
                <select name="material_type" class="form-select">
                    <option value="">Auto-detect</option>
                    <option value="pdf" @selected(old('material_type')=='pdf')>PDF</option>
                    <option value="video" @selected(old('material_type')=='video')>Video (external)</option>
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label">External File URL (video link or hosted file)</label>
                <input name="file_url" class="form-control" value="{{ old('file_url') }}" placeholder="https://...">
            </div>

            <div class="col-md-6">
                <label class="form-label">Upload PDF (max 20MB)</label>
                <input type="file" name="pdf_file" accept="application/pdf" class="form-control">
            </div>

            <div class="col-12">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
            </div>

            <div class="col-md-3">
                <label class="form-label">Visibility</label>
                <select name="visibility" class="form-select">
                    <option value="published" @selected(old('visibility','published')=='published')>Published</option>
                    <option value="draft" @selected(old('visibility')=='draft')>Draft</option>
                    <option value="archived" @selected(old('visibility')=='archived')>Archived</option>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Preview (free)</label>
                <select name="is_preview" class="form-select">
                    <option value="0" @selected(old('is_preview')==='0')>No</option>
                    <option value="1" @selected(old('is_preview')==='1')>Yes</option>
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label">Position</label>
                <input type="number" name="position" class="form-control" value="{{ old('position', 0) }}">
            </div>

            <div class="col-md-4">
                <label class="form-label">Duration (seconds)</label>
                <input type="number" name="duration_seconds" class="form-control" value="{{ old('duration_seconds') }}" placeholder="e.g. 360">
                <small class="text-muted">Optional — useful for videos.</small>
            </div>

            <div class="col-12">
                <button class="btn btn-primary">Save</button>
                <a href="{{ route('admin.materials.index') }}" class="btn btn-light">Cancel</a>
            </div>
        </div>
    </form>
</div>
@endsection
