<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-white py-3 px-4 rounded shadow"
            style="background: linear-gradient(90deg,#16A34A,#22C55E,#4ADE80); font-family: 'Segoe UI', sans-serif;">
            📚 Topics List
        </h2>
    </x-slot>

    <div class="p-6">
        {{-- Add Topic Button --}}
        <div class="flex justify-between mb-4">
            <a href="{{ route('admin.topics.create') }}"
               class="px-4 py-2 rounded-lg shadow bg-gradient-to-r from-green-500 to-green-700 text-primary font-semibold hover:opacity-90 transition">
                ➕ Add Topic
            </a>

            {{-- Back to Chapters --}}
            <a href="{{ route('admin.chapters.index') }}"
               class="px-4 py-2 rounded-lg shadow bg-gradient-to-r from-purple-500 to-purple-700 text-primary font-semibold hover:opacity-90 transition">
                🔙 Back to Chapters
            </a>

             <a href="{{ route('admin.materials.index') }}"
               class="px-4 py-2 rounded-lg shadow bg-gradient-to-r from-purple-500 to-purple-700 text-primary font-semibold hover:opacity-90 transition">
                🔙 Add Metrials
            </a>
        </div>

        {{-- Topics Table --}}
        <div class="overflow-x-auto rounded-lg shadow-lg border border-gray-200">
            <table class="w-full border-collapse">
                <thead>
                    <tr style="background: linear-gradient(90deg,#16A34A,#22C55E);" class="text-white">
                        <th class="px-4 py-3 text-left">#</th>
                        <th class="px-4 py-3 text-left">📖 Chapter</th>
                        <th class="px-4 py-3 text-left">📝 Topic Name</th>
                        <th class="px-4 py-3 text-left">📌 Description</th>
                        <th class="px-4 py-3 text-center">⚙️ Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($topics as $topic)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="border px-4 py-2 font-semibold text-gray-700">{{ $loop->iteration }}</td>
                            <td class="border px-4 py-2 text-indigo-700 font-medium">
                                {{ $topic->chapter->chapter_name ?? '-' }}
                            </td>
                            <td class="border px-4 py-2 text-gray-800 font-semibold">
                                {{ $topic->topic_name }}
                            </td>
                            <td class="border px-4 py-2 text-gray-600">
                                {{ $topic->description ?? '-' }}
                            </td>
                            <td class="border px-4 py-2 text-center">
                                <a href="{{ route('admin.topics.edit', $topic) }}"
                                   class="px-3 py-1 rounded bg-yellow-400 text-black font-semibold shadow hover:bg-yellow-500 transition">
                                    ✏️ Edit
                                </a>
                                <form action="{{ route('admin.topics.destroy', $topic) }}"
                                      method="POST" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                            class="px-3 py-1 rounded bg-red-600 text-white font-semibold shadow hover:bg-red-700 transition ml-2"
                                            onclick="return confirm('Are you sure to delete this topic?')">
                                        🗑️ Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-6 text-gray-500 font-medium">
                                🚫 No topics found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="mt-4">
            {{ $topics->links() }}
        </div>
    </div>
</x-app-layout>
