<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Edit Chapter</h2>
    </x-slot>

    <div class="p-6 max-w-xl mx-auto bg-white shadow rounded-lg">
        {{-- Validation Errors --}}
        @if ($errors->any())
            <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
                <ul class="list-disc ml-5 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.chapters.update', $chapter->id) }}">
            @csrf
            @method('PUT')

            {{-- Course --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Select Course <span class="text-red-500">*</span></label>
                <select id="course-dropdown" name="course_id" class="w-full border rounded px-3 py-2" required>
                    <option value="">-- Choose Course --</option>
                    @foreach($courses as $c)
                        <option value="{{ $c->id }}"
                            {{ (old('course_id', $chapter->subject->course_id) == $c->id) ? 'selected' : '' }}>
                            {{ $c->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Subject --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Select Subject <span class="text-red-500">*</span></label>
                <select name="subject_id" id="subject-dropdown" class="w-full border rounded px-3 py-2" required>
                    <option value="">-- Choose Subject --</option>
                </select>
            </div>

            {{-- Chapter Name --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Chapter Name <span class="text-red-500">*</span></label>
                <input type="text" name="chapter_name"
                       value="{{ old('chapter_name', $chapter->chapter_name) }}"
                       class="w-full border rounded px-3 py-2" required>
            </div>

            {{-- Description --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Description</label>
                <textarea name="description" class="w-full border rounded px-3 py-2" rows="3">{{ old('description', $chapter->description) }}</textarea>
            </div>

            <div class="flex items-center gap-4">
                <x-primary-button>Update</x-primary-button>
                <a href="{{ route('admin.chapters.index', ['subject_id' => $chapter->subject_id]) }}" class="text-gray-600 hover:underline">Cancel</a>
            </div>
        </form>
    </div>

    {{-- Ajax Script --}}
    @section('scripts')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        const preselectedSubjectId = "{{ old('subject_id', $chapter->subject_id) }}";

        function loadSubjects(courseId, selectedId = null) {
            const $subject = $('#subject-dropdown');
            if (!courseId) {
                $subject.html('<option value="">-- Choose Subject --</option>');
                return;
            }
            $subject.html('<option value="">-- Loading... --</option>');
            $.get("{{ url('/admin/get-subjects') }}/" + courseId, function (data) {
                let html = '<option value="">-- Choose Subject --</option>';
                data.forEach(function (s) {
                    const sel = (String(selectedId) === String(s.id)) ? 'selected' : '';
                    html += `<option value="${s.id}" ${sel}>${s.subject_name}</option>`;
                });
                $subject.html(html);
            });
        }

        $(document).ready(function () {
            const $course = $('#course-dropdown');
            const initialCourse = $course.val();
            if (initialCourse) {
                loadSubjects(initialCourse, preselectedSubjectId);
            }

            $course.on('change', function () {
                loadSubjects(this.value);
            });
        });
    </script>
    @endsection
</x-app-layout>
