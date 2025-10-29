<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-blue-700">➕ Add New Subject</h2>
    </x-slot>

    <div class="container mt-4">
        <div class="card shadow-lg border-0 rounded-lg">
            <div class="card-header bg-gradient text-white" style="background: linear-gradient(45deg,#0062E6,#33AEFF);">
                <h5 class="mb-0">Subject Details</h5>
            </div>
            <div class="card-body p-4">
                
                {{-- Validation Errors --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>⚠️ {{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.subjects.store') }}">
                    @csrf

                    {{-- Course --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark">Select Course <span class="text-danger">*</span></label>
                        <select name="course_id" class="form-select border-primary shadow-sm" required>
                            <option value="">-- Choose Course --</option>
                            @foreach($courses as $c)
                                <option value="{{ $c->id }}">{{ $c->name ?? $c->course_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Subject Name --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark">Subject Name <span class="text-danger">*</span></label>
                        <input type="text" name="subject_name" 
                               value="{{ old('subject_name') }}"
                               class="form-control border-primary shadow-sm" 
                               placeholder="Enter Subject Name" required>
                    </div>

                    {{-- Description --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark">Description</label>
                        <textarea name="description" rows="3"
                                  class="form-control border-primary shadow-sm"
                                  placeholder="Enter short description">{{ old('description') }}</textarea>
                    </div>

                    {{-- Buttons --}}
                    <div class="d-flex justify-content-between">
                        <button type="submit" class="btn btn-success px-4 py-2 shadow-sm">
                            💾 Save Subject
                        </button>
                        <a href="{{ route('admin.subjects.index') }}" class="btn btn-secondary px-4 py-2 shadow-sm">
                            ❌ Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
