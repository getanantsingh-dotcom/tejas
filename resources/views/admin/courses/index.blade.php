@extends('layouts.app')

@section('content')
@php
    // Helpers usable in Blade
    use Illuminate\Support\Facades\Storage;
@endphp

<div class="container py-5">

    {{-- 🌟 Page Header and CTA --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold text-dark mb-0 d-flex align-items-center">
                <i class="bi bi-journal-check me-2 text-primary"></i> Manage Courses
            </h1>
            <small class="text-muted">
                Total Courses: <span class="fw-semibold text-primary">{{ $courses->total() }}</span>
                @if(request('q'))
                    &middot; Showing results for: "<span class="fw-semibold text-danger">{{ request('q') }}</span>"
                @endif
            </small>
        </div>
        <div class="d-flex gap-2">
            @if(request('q'))
                <a href="{{ route('admin.courses.index') }}" class="btn btn-outline-secondary d-flex align-items-center">
                    <i class="bi bi-x-circle me-1"></i> Clear Search
                </a>
            @endif
            <a href="{{ route('admin.courses.create') }}" class="btn btn-primary d-flex align-items-center shadow-sm">
                <i class="bi bi-plus-circle-fill me-1"></i> Add New Course
            </a>
        </div>
    </div>

    {{-- 💬 Flash Message --}}
    @if(session('success'))
        <div class="alert alert-success d-flex align-items-center shadow-sm border-0 mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2 fs-5"></i>
            <div>{{ session('success') }}</div>
        </div>
    @endif

    {{-- 🔍 Search --}}
    <form method="GET" class="card shadow-sm mb-4 p-3 bg-light border-0">
        <div class="row g-3 align-items-center">
            <div class="col-md-7">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
                    <input type="text" name="q" class="form-control border-start-0"
                           value="{{ request('q') }}" placeholder="Search by course name or slug...">
                </div>
            </div>
            <div class="col-md-3"></div>
            <div class="col-md-2">
                <button class="btn btn-dark w-100 fw-semibold d-flex align-items-center justify-content-center">
                    <i class="bi bi-funnel-fill me-1"></i> Filter
                </button>
            </div>
        </div>
    </form>

    {{-- 📋 Table --}}
    <div class="card shadow-lg border-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="bg-dark text-white">
                    <tr>
                        <th class="py-3 px-3" style="width:5%">ID</th>
                        <th class="py-3" style="width:30%">Course Details</th>
                        <th class="py-3" style="width:15%">Slug</th>
                        <th class="py-3" style="width:10%">Duration</th>
                        <th class="py-3" style="width:15%">Created On</th>
                        <th class="py-3 text-center" style="width:25%">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($courses as $course)
                    <tr>
                        {{-- ID --}}
                        <td class="fw-semibold text-secondary px-3">{{ $course->id }}</td>

                        {{-- Course Details --}}
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                {{-- Thumbnail (uses Storage::url + normalization + fallback) --}}
                                <div style="flex-shrink: 0;">
                                    @php
                                        $thumbRel = $course->thumbnail; // e.g. "courses/thumbs/abc.jpg"
                                        $thumbRel = $thumbRel ? ltrim(str_replace('\\','/',$thumbRel), '/') : null;
                                        $thumbUrl = $thumbRel ? Storage::url($thumbRel) : null; // => /storage/...
                                    @endphp

                                    @if($thumbUrl)
                                        <img src="{{ $thumbUrl }}"
                                             alt="thumb"
                                             style="width:60px;height:60px;object-fit:cover"
                                             class="rounded shadow-sm border"
                                             onerror="this.onerror=null;this.src='https://placehold.co/120x120?text=No+Img';">
                                    @else
                                        <div class="rounded bg-light d-flex align-items-center justify-content-center border border-dashed"
                                             style="width:60px;height:60px;border-style:dashed!important;">
                                            <i class="bi bi-card-image text-muted fs-5"></i>
                                        </div>
                                    @endif
                                </div>

                                {{-- Name + badges --}}
                                <div>
                                    <div class="fw-bold text-primary">{{ $course->name }}</div>
                                    <div class="small mt-1 d-flex gap-2 flex-wrap">
                                        @if(isset($course->status) && $course->status)
                                            @if($course->status === 'active')
                                                <span class="badge bg-success-subtle text-success border border-success">Active</span>
                                            @elseif($course->status === 'draft')
                                                <span class="badge bg-warning-subtle text-warning border border-warning">Draft</span>
                                            @else
                                                <span class="badge bg-secondary-subtle text-secondary border border-secondary">Inactive</span>
                                            @endif
                                        @endif

                                        @if(isset($course->is_featured) && (int)$course->is_featured === 1)
                                            <span class="badge bg-info text-dark">Featured 🌟</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </td>

                        {{-- Slug + Copy --}}
                        <td>
                            @if(!empty($course->slug))
                                <div class="d-flex align-items-center gap-2">
                                    <code class="small m-0 bg-light rounded px-2 py-1 text-dark">
                                        {{ \Illuminate\Support\Str::limit($course->slug, 15) }}
                                    </code>
                                    <button type="button"
                                            class="btn btn-outline-dark btn-sm p-1"
                                            data-copy="{{ $course->slug }}"
                                            title="Copy slug" style="line-height: 1;">
                                        <i class="bi bi-clipboard"></i>
                                    </button>
                                </div>
                            @else
                                <span class="text-danger small fw-semibold">Missing Slug</span>
                            @endif
                        </td>

                        {{-- Duration --}}
                        <td>
                            <span class="badge bg-secondary rounded-pill">
                                <i class="bi bi-clock-fill me-1"></i> {{ $course->duration ?: 'N/A' }}
                            </span>
                        </td>

                        {{-- Created --}}
                        <td>
                            <span class="text-muted small">
                                {{ $course->created_at ? $course->created_at->format('d M, Y') : '-' }}
                            </span>
                        </td>

                        {{-- Actions --}}
                        <td class="text-center">
                            <div class="btn-group shadow-sm" role="group">
                                {{-- Public View --}}
                                @if(!empty($course->slug))
                                    <a href="{{ route('courses.show', $course) }}"
                                       class="btn btn-sm btn-outline-info" target="_blank" title="View Public Page">
                                        <i class="bi bi-eye"></i> View
                                    </a>
                                @else
                                    <button class="btn btn-sm btn-outline-secondary" disabled title="Add slug to enable public view">
                                        <i class="bi bi-eye-slash"></i> View
                                    </button>
                                @endif

                                {{-- Edit --}}
                                <a href="{{ route('admin.courses.edit', $course->id) }}"
                                   class="btn btn-sm btn-outline-primary" title="Edit Course Details">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>

                                {{-- Delete --}}
                                <form action="{{ route('admin.courses.destroy', $course->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete the course: {{ $course->name }}? This action cannot be undone.');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete Course">
                                        <i class="bi bi-trash"></i> Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5 bg-light">
                            <i class="bi bi-exclamation-circle h4 d-block mb-2"></i>
                            <p class="mb-0">No courses found matching your criteria. Try adjusting your search.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- 📄 Pagination --}}
    <div class="mt-4 d-flex justify-content-center">
        {{ $courses->links('pagination::bootstrap-5') }}
    </div>
</div>

{{-- JS: Copy slug --}}
@push('scripts')
<script>
document.addEventListener('click', function(e){
    const btn = e.target.closest('button[data-copy]');
    if(!btn) return;
    const text = btn.getAttribute('data-copy') || '';
    if(!text) return;

    navigator.clipboard.writeText(text).then(function(){
        const icon = btn.querySelector('i');
        const originalClass = icon ? icon.className : 'bi bi-clipboard';
        if(icon) {
            icon.className = 'bi bi-check-lg text-success';
        } else {
            btn.textContent = 'Copied!';
        }
        setTimeout(() => {
            if(icon) icon.className = originalClass;
            else btn.textContent = '';
        }, 1200);
    });
});
</script>
@endpush
@endsection
