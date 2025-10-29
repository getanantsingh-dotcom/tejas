<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Add Chapter</h2>
    </x-slot>

    <div class="p-6 max-w-xl mx-auto bg-white shadow rounded-lg">
        @if ($errors->any())
            <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
                <ul class="list-disc ml-5 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.chapters.store') }}">
            @csrf

            {{-- Course --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">
                    Select Course <span class="text-red-500">*</span>
                </label>
                <select id="course-dropdown" name="course_id"
                        class="w-full border rounded px-3 py-2" required>
                    <option value="">-- Choose Course --</option>
                    @foreach($courses as $c)
                        <option value="{{ $c->id }}"
                            {{ (old('course_id', $prefillCourseId ?? '') == $c->id) ? 'selected' : '' }}>
                            {{ $c->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Subject (depends on course) --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">
                    Select Subject <span class="text-red-500">*</span>
                </label>
                <select name="subject_id" id="subject-dropdown"
                        class="w-full border rounded px-3 py-2" required>
                    <option value="">-- Choose Subject --</option>
                </select>
            </div>

            {{-- Chapter Name --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">
                    Chapter Name <span class="text-red-500">*</span>
                </label>
                <input type="text" name="chapter_name"
                       value="{{ old('chapter_name') }}"
                       class="w-full border rounded px-3 py-2" required>
            </div>

            {{-- Description --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Description</label>
                <textarea name="description" class="w-full border rounded px-3 py-2" rows="3">
                    {{ old('description') }}
                </textarea>
            </div>

            <div class="flex items-center gap-4">
                <x-primary-button>SAVE</x-primary-button>
                <a href="{{ route('admin.chapters.index', ['subject_id' => old('subject_id', $prefillSubjectId ?? null)]) }}"
                   class="text-gray-600 hover:underline">Cancel</a>
            </div>
        </form>
    </div>

    @section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $('#course-dropdown').on('change', function () {
        let courseID = this.value;
        let $subject = $("#subject-dropdown");

        $subject.html('<option value="">-- Loading... --</option>');

        if(courseID){
            $.get("{{ url('/admin/get-subjects') }}/" + courseID, function (data) {
                console.log("Subjects Response:", data); // ✅ Debugging log

                $subject.empty();
                $subject.append('<option value="">-- Choose Subject --</option>');

                if (data.length === 0) {
                    $subject.append('<option value="">No subjects found</option>');
                } else {
                    $.each(data, function (index, s) {
                        $subject.append('<option value="' + s.id + '">' + s.subject_name + '</option>');
                    });
                }
            }).fail(function(xhr){
                console.error("Error:", xhr.responseText);
                alert("Error fetching subjects. Check console.");
            });
        } else {
            $subject.html('<option value="">-- Choose Subject --</option>');
        }
    });
</script>
@endsection

</x-app-layout>
