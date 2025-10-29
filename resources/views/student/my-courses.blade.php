<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl">My Courses</h2></x-slot>
    <div class="p-6 grid md:grid-cols-2 gap-4">
        @forelse($courses as $course)
            <div class="p-4 border rounded">
                <h3 class="font-bold text-lg mb-2">#{{ $course->id }} {{ $course->name ?? $course->course_name ?? 'Course' }}</h3>
                <a class="text-blue-600 underline" href="{{ route('student.course.subjects', $course) }}">Open</a>
            </div>
        @empty
            <p>No enrollments yet.</p>
        @endforelse
    </div>
</x-app-layout>
