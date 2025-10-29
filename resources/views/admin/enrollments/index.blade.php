<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl">Enrollments</h2></x-slot>
    <div class="p-6">
        <form method="POST" action="{{ route('admin.enrollments.store') }}" class="flex gap-4 mb-6">
            @csrf
            <select name="student_id" class="border px-3 py-2">
                @foreach($students as $st)
                    <option value="{{ $st->id }}">{{ $st->name }} ({{ $st->email }})</option>
                @endforeach
            </select>
            <select name="course_id" class="border px-3 py-2">
                @foreach($courses as $c)
                    <option value="{{ $c->id }}">{{ $c->course_name }}</option>
                @endforeach
            </select>
            <x-primary-button>Enroll</x-primary-button>
        </form>

        <table class="w-full border">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border px-3 py-2">Student</th>
                    <th class="border px-3 py-2">Course</th>
                    <th class="border px-3 py-2">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($enrollments as $en)
                    <tr>
                        <td class="border px-3 py-2">{{ $en->user->name }}</td>
                        <td class="border px-3 py-2">{{ $en->course->course_name }}</td>
                        <td class="border px-3 py-2">
                            <form action="{{ route('admin.enrollments.destroy',$en) }}" method="POST">
                                @csrf @method('DELETE')
                                <button class="text-red-600" onclick="return confirm('Remove?')">Remove</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        {{ $enrollments->links() }}
    </div>
</x-app-layout>
