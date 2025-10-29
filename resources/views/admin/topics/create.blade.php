<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-white py-3 px-4 rounded shadow" 
            style="background: linear-gradient(90deg,#9333EA,#7C3AED,#6D28D9); font-family: 'Segoe UI', sans-serif;">
            ➕ Add New Topic
        </h2>
    </x-slot>

    <div class="container mt-4">
        <div class="card shadow-lg border-0 rounded-lg">
            <div class="card-header bg-gradient text-white" style="background: linear-gradient(45deg,#9333EA,#7C3AED);">
                <h5 class="mb-0">Topic Details</h5>
            </div>
            <div class="card-body p-4">
                
                {{-- Validation Errors --}}
                @if ($errors->any())
                    <div class="alert alert-danger shadow-sm">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>⚠️ {{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.topics.store') }}">
                    @csrf

                    {{-- Chapter Dropdown --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark">Select Chapter <span class="text-danger">*</span></label>
                        <select name="chapter_id" class="form-select border-purple-500 shadow-sm" required>
                            <option value="">-- Choose Chapter --</option>
                            @foreach($chapters as $ch)
                                <option value="{{ $ch->id }}" {{ old('chapter_id') == $ch->id ? 'selected' : '' }}>
                                    {{ $ch->chapter_name }} ({{ $ch->subject->subject_name ?? 'No Subject' }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Topic Name --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark">Topic Name <span class="text-danger">*</span></label>
                        <input type="text" name="topic_name" 
                               value="{{ old('topic_name') }}"
                               class="form-control border-purple-500 shadow-sm" 
                               placeholder="Enter Topic Name" required>
                    </div>

                    {{-- Description --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark">Description</label>
                        <textarea name="description" rows="3"
                                  class="form-control border-purple-500 shadow-sm"
                                  placeholder="Enter short description">{{ old('description') }}</textarea>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="d-flex justify-content-between">
                        <button type="submit" class="btn btn-success px-4 py-2 shadow-sm">
                            💾 Save Topic
                        </button>
                        <a href="{{ route('admin.topics.index') }}" class="btn btn-secondary px-4 py-2 shadow-sm">
                            ❌ Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
