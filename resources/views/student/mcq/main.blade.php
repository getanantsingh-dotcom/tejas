@extends('layouts.student')

@section('content')
<div class="container mx-auto py-8 px-4">
    <h2 class="text-3xl font-extrabold text-gray-800 dark:text-white mb-8 flex items-center gap-3">
        <i class="fa-solid fa-layer-group text-4xl text-indigo-600"></i>
        Select a Topic (Set) to Start Your MCQ Test
    </h2>

    @if($topics->isEmpty())
        <div class="text-center text-gray-500 dark:text-gray-400 py-12 bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-indigo-200 dark:border-gray-700">
            <i class="fa-solid fa-circle-exclamation text-6xl text-indigo-500 mb-4"></i>
            <p class="text-xl font-semibold">No MCQ sets available yet for your course.</p>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
            @foreach($topics as $topic)
                {{-- Card Container with Premium CSS --}}
                <div class="group bg-white dark:bg-gray-800 rounded-xl shadow-xl border border-gray-200 dark:border-gray-700 
                            transition-all duration-300 transform hover:scale-[1.03] relative overflow-hidden cursor-pointer
                            hover:shadow-indigo-500/30 dark:hover:shadow-indigo-900/50 hover:shadow-2xl hover:border-indigo-400"
                            onclick="startMcq('{{ $topic->set_number }}')">
                    
                    <div class="absolute top-0 right-0 p-3 bg-indigo-500 rounded-bl-xl shadow-md">
                        <i class="fa-solid fa-check-to-slot text-white text-xl"></i>
                    </div>

                    {{-- Dynamic Background Layer (Subtle glow/overlay on hover) --}}
                    <div class="absolute inset-0 bg-gradient-to-br from-indigo-500/5 to-purple-500/5 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>

                    <div class="relative z-10 p-6 flex flex-col justify-between h-full">
                        <div>
                            {{-- Set Number/Badge --}}
                            <div class="inline-block px-4 py-1.5 mb-3 rounded-full text-sm font-bold 
                                        bg-indigo-100 dark:bg-indigo-900 text-indigo-700 dark:text-indigo-400 border border-indigo-300 dark:border-indigo-700">
                                Set #{{ $topic->set_number }}
                            </div>

                            <h3 class="text-2xl font-extrabold text-gray-800 dark:text-white mb-2 leading-tight">
                                {{ $topic->title ?? 'Practice Session' }}
                            </h3>
                            <p class="text-base text-gray-600 dark:text-gray-300 leading-relaxed">
                                <i class="fa-solid fa-circle-info mr-2 text-indigo-400"></i>
                                Contains questions to boost your performance.
                            </p>
                            
                            {{-- Separator --}}
                            <div class="w-1/4 h-1 bg-indigo-400/50 mt-4 rounded-full group-hover:w-1/2 transition-all duration-300"></div>
                        </div>

                        <div class="mt-6">
                            <button
                                class="w-full py-3 px-4 bg-gradient-to-r from-green-500 to-teal-600 text-white font-bold rounded-lg 
                                       shadow-lg shadow-green-500/40 dark:shadow-green-700/50 
                                       hover:from-green-600 hover:to-teal-700 transition-all duration-300 transform hover:scale-[1.01]">
                                <i class="fa-solid fa-play-circle mr-2"></i> START TEST
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

@endsection

@section('scripts')
<script>
document.addEventListener("DOMContentLoaded", function() {
    window.startMcq = function(setNumber) {
        // Using a modern, cleaner confirmation prompt
        const confirmationMessage = `Are you ready to start Set ${setNumber} MCQ Test?
(Best of Luck)`;
        
        if (confirm("📢 Confirmation:\n\n" + confirmationMessage)) {
            // redirect to route: /student/mcq/{setNumber}/start
            window.location.href = `/student/mcq/${setNumber}/start`;
        }
    };
});
</script>
@endsection