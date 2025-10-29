<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-white py-3 px-4 rounded shadow" 
            style="background: linear-gradient(90deg,#1E3A8A,#2563EB,#3B82F6); font-family: 'Segoe UI', sans-serif;">
            📚 Chapters 
            @if($subject)
                for <span class="text-yellow-300">{{ $subject->subject_name }}</span>
                <span class="text-gray-200">({{ $subject->course->name ?? '-' }})</span>
            @else
                <span class="text-gray-200">(All Subjects)</span>
            @endif
        </h2>
    </x-slot>

    <div class="p-6 flex gap-3">
        {{-- Add Chapter Button --}}
        @if($subject)
            <a href="{{ route('admin.chapters.create', ['subject_id' => $subject->id]) }}" 
               class="px-4 py-2 rounded-lg shadow bg-gradient-to-r from-green-500 to-green-700 text-white font-semibold hover:opacity-90 transition">
                ➕ Add Chapter
            </a>
        @else
            <a href="{{ route('admin.chapters.create') }}" 
               class="px-4 py-2  rounded-lg shadow bg-gradient-to-r from-blue-500 to-blue-700 text-primary font-semibold hover:opacity-90 transition">
                ➕ Add Chapter
            </a>
        @endif

         {{--  All Chapter --}}
        <a href="{{ route('admin.chapters.index') }}" 
           class="px-4 py-2 rounded-lg shadow bg-gradient-to-r from-purple-500 to-purple-700 text-primary font-semibold hover:opacity-90 transition">
            All Chapters
        </a>
          <a href="{{ route('admin.topics.index') }}" 
           class="px-4 py-2 rounded-lg shadow bg-gradient-to-r from-purple-500 to-purple-700 text-primary font-semibold hover:opacity-90 transition">
            Add Topics
        </a>

        {{-- 🔙 Back to Subjects Button --}}
        <a href="{{ route('admin.subjects.index') }}" 
           class="px-4 py-2 rounded-lg shadow bg-gradient-to-r from-purple-500 to-purple-700 text-primary font-semibold hover:opacity-90 transition">
            🔙 Back to Subjects
        </a>
    </div>

    {{-- Chapter Table --}}
    <div class="p-6">
        <div class="overflow-x-auto rounded-lg shadow-lg border border-gray-200">
            <table class="w-full border-collapse">
                <thead>
                    <tr style="background: linear-gradient(90deg,#4F46E5,#6366F1);" class="text-white">
                        <th class="px-4 py-3 text-left">#</th>
                        <th class="px-4 py-3 text-left">📖 Subject</th>
                        <th class="px-4 py-3 text-left">📘 Chapter</th>
                        <th class="px-4 py-3 text-center">⚙️ Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($chapters as $ch)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="border px-4 py-2 font-semibold text-gray-700">{{ $loop->iteration }}</td>
                            <td class="border px-4 py-2 text-indigo-700 font-medium">
                                {{ $ch->subject->subject_name ?? '-' }}
                            </td>
                            <td class="border px-4 py-2 text-gray-800 font-semibold">{{ $ch->chapter_name }}</td>
                            <td class="border px-4 py-2 text-center">
                                <a href="{{ route('admin.chapters.edit', $ch) }}" 
                                   class="px-3 py-1 rounded bg-yellow-400 text-black font-semibold shadow hover:bg-yellow-500 transition">
                                    ✏️ Edit
                                </a>
                                <form action="{{ route('admin.chapters.destroy', $ch) }}" 
                                      method="POST" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" 
                                            class="px-3 py-1 rounded bg-red-600 text-white font-semibold shadow hover:bg-red-700 transition ml-2"
                                            onclick="return confirm('Are you sure to delete this chapter?')">
                                        🗑️ Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-6 text-gray-500 font-medium">
                                🚫 No chapters found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="mt-4">
            {{ $chapters->links() }}
        </div>
    </div>
</x-app-layout>
