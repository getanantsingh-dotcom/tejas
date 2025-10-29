@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Study Materials</h3>
        <a href="{{ route('admin.materials.create') }}" class="btn btn-success">Add Material</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-6">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Search title, file or pdf...">
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary w-100">Search</button>
        </div>
        @if(request('q'))
        <div class="col-md-2">
            <a href="{{ route('admin.materials.index') }}" class="btn btn-outline-secondary w-100">Reset</a>
        </div>
        @endif
    </form>

    <div class="table-responsive shadow-sm">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Type</th>
                    <th>Topic / Chapter</th>
                    <th>Course</th>
                    <th>Preview</th>
                    <th>Visibility</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($materials as $m)
                <tr>
                    <td>{{ $m->id }}</td>
                    <td>
                        <div class="fw-semibold">{{ $m->title }}</div>
                        @if($m->description)
                            <div class="small text-muted">{{ \Illuminate\Support\Str::limit($m->description,80) }}</div>
                        @endif
                    </td>
                    <td>{{ ucfirst($m->material_type) }}</td>
                    <td>
                        @if($m->topic)
                            {{ $m->topic->topic_name }}
                            <div class="small text-muted">
                                {{ optional($m->topic->chapter)->chapter_name }} - {{ optional($m->topic->chapter->subject)->subject_name }}
                            </div>
                        @endif
                    </td>
                    <td>{{ optional($m->course)->name ?? '-' }}</td>
                    <td>
                        @if((bool)$m->is_preview)
                            <span class="badge bg-success">Yes</span>
                        @else
                            <span class="badge bg-secondary">No</span>
                        @endif
                    </td>
                    <td>{{ ucfirst($m->visibility) }}</td>
                    <td class="text-nowrap">
                        <a href="{{ $m->display_url }}" target="_blank" class="btn btn-sm btn-outline-info">Open</a>
                        <a href="{{ route('admin.materials.edit', $m->id) }}" class="btn btn-sm btn-outline-primary">Edit</a>

                        <form action="{{ route('admin.materials.destroy', $m->id) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Delete material?');">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center text-muted">No materials found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $materials->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
