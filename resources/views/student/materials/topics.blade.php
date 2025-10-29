@extends('layouts.student')

@section('content')
    <x-slot name="header">
        {{-- Font Awesome CDN link for icons --}}
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" xintegrity="sha512-SnH5WK+bZxgPHs44uWIX+LLMDJzLQQA1k84D51gTf9T1XpG+4I73+d753x+72d829929d6b63d7e5d8a0" crossorigin="anonymous" referrerpolicy="no-referrer" />
        
        {{-- Styled Header with Gradient and Icon --}}
        <h2 class="font-semibold text-2xl text-transparent bg-clip-text bg-gradient-to-r from-purple-600 to-indigo-600 dark:from-purple-400 dark:to-indigo-400 flex items-center gap-3">
            {{-- Changed icon to represent chapter/list of topics --}}
            <i class="fa-solid fa-list-check text-purple-500"></i>
            <span>{{ $chapter->chapter_name ?? 'Chapter' }} - Topics</span>
        </h2>
    </x-slot>

    <div class="py-8 sm:py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- 🚫 No Topics --}}
            @if($topics->isEmpty())
                <div class="bg-yellow-100 dark:bg-yellow-900/50 border-l-4 border-yellow-500 text-yellow-700 dark:text-yellow-300 p-6 rounded-xl shadow-lg">
                    <p class="font-bold flex items-center gap-2 text-lg">
                        <i class="fa-solid fa-circle-info"></i> No Topics Found
                    </p>
                    <p class="mt-1">Currently, there are no topics available for this chapter.</p>
                </div>
            @else

                {{-- 🌈 Responsive Grid --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($topics as $topic)
                        @php
                            // Determine status (Assuming $topic->is_read exists)
                            // Fallback to random for demonstration if property is missing
                            $isRead = $topic->is_read ?? (rand(0, 1) === 1); 

                            // Determine material type for icons (Fallback to random for demonstration)
                            $materialType = $topic->material_type ?? ['video', 'pdf', 'both'][array_rand(['video', 'pdf', 'both'])];

                            // Gradient styling based on status
                            $bgGradient = $isRead 
                                ? 'from-green-400 via-green-500 to-emerald-600' // Completed Topic
                                : 'from-yellow-400 via-amber-500 to-orange-600'; // Uncompleted Topic (Action required)

                            $hoverGlow = $isRead 
                                ? 'hover:shadow-[0_0_25px_rgba(34,197,94,0.8)] border-green-700'
                                : 'hover:shadow-[0_0_25px_rgba(251,191,36,0.8)] border-orange-700';

                            $statusText = $isRead ? 'Completed' : 'Start Now';
                            $statusIcon = $isRead ? 'fa-solid fa-check-double' : 'fa-solid fa-play';
                            $statusTag = $isRead ? 'bg-green-700/80 text-white' : 'bg-orange-600/80 text-white';
                            $statusColor = $isRead ? 'text-green-900' : 'text-orange-900'; // Icon color on card
                        @endphp

                        <a href="{{ route('student.materials.materials', [
                            'subject' => $subject->id,
                            'chapter' => $chapter->id,
                            'topic' => $topic->id
                        ]) }}" 
                        class="relative block rounded-2xl shadow-xl border-b-4 border-r-4 transition-all duration-300 transform hover:scale-[1.03] overflow-hidden {{ $hoverGlow }}">
                            
                            {{-- 🌈 Animated Background Layer --}}
                            <div class="absolute inset-0 bg-gradient-to-br {{ $bgGradient }} animate-gradient-x opacity-90"></div>
                            
                            {{-- ✨ Overlay Content --}}
                            <div class="relative z-10 p-6 sm:p-8 text-white">
                                
                                {{-- 🏷️ Title + Icon --}}
                                <div class="flex items-start justify-between mb-3">
                                    <h3 class="text-xl sm:text-2xl font-extrabold flex items-center gap-2 drop-shadow-md">
                                        <i class="fa-solid fa-book-open-reader"></i>
                                        {{ $topic->topic_name }}
                                    </h3>
                                    {{-- Status circle icon for quick view --}}
                                    <i class="{{ $statusIcon }} text-3xl text-white/90 drop-shadow-md"></i> 
                                </div>

                                {{-- 📝 Description --}}
                                <p class="text-sm sm:text-base font-medium text-white/90 mb-4 line-clamp-2 drop-shadow-sm">
                                    {{ Str::limit($topic->description ?? '', 80, '...') ?: 'No description available for this topic.' }}
                                </p>

                                {{-- 🎥 Materials + Status --}}
                                <div class="pt-3 border-t border-white/40 flex items-center justify-between">
                                    <div class="flex items-center gap-3 text-lg">
                                        <span class="font-semibold text-white/90 drop-shadow-sm">Materials:</span>
                                        {{-- Dynamic material icons --}}
                                        @if ($materialType == 'video' || $materialType == 'both')
                                            <i class="fab fa-youtube text-red-600 bg-white/90 p-2 rounded-full text-base hover:scale-110 transition-transform shadow-md" title="Video"></i>
                                        @endif
                                        @if ($materialType == 'pdf' || $materialType == 'both')
                                            <i class="fas fa-file-pdf text-indigo-600 bg-white/90 p-2 rounded-full text-base hover:scale-110 transition-transform shadow-md" title="PDF"></i>
                                        @endif
                                    </div>

                                    {{-- Status Tag (Completed / Start Now) --}}
                                    <span class="text-xs sm:text-sm font-extrabold px-3 py-1 rounded-full {{ $statusTag }} flex items-center gap-2 shadow-lg hover:shadow-xl transition-shadow">
                                        <i class="fa-solid fa-arrow-right-long text-white animate-pulse"></i>
                                        {{ $statusText }}
                                    </span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    {{-- 🌈 Gradient Animation CSS --}}
    <style>
        @keyframes gradient-x {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }
        .animate-gradient-x {
            background-size: 200% 200%;
            animation: gradient-x 5s ease infinite;
        }
    </style>
@endsection
