@extends('layouts.student')

@section('content')

    <x-slot name="header">
        {{-- Font Awesome CDN link for icons --}}
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" xintegrity="sha512-SnH5WK+bZxgPHs44uWIX+LLMDJzLQQA1k84D51gTf9T1XpG+4I73+d753x+72d829929d6b63d7e5d8a0" crossorigin="anonymous" referrerpolicy="no-referrer" />
        
        {{-- Styled Header with Gradient and Icon --}}
        <h2 class="font-semibold text-2xl text-transparent bg-clip-text bg-gradient-to-r from-purple-600 to-indigo-600 dark:from-purple-400 dark:to-indigo-400 flex items-center gap-3">
            {{-- Icon representing the Subject/Overall Course --}}
            <i class="fa-solid fa-graduation-cap text-purple-500"></i>
            <span>{{ $subject->subject_name ?? 'Unknown Subject' }} - Chapters</span>
        </h2>
    </x-slot>

    <div class="py-8 sm:py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- 🚫 No Chapters --}}
            @if($chapters->isEmpty())
                <div class="bg-yellow-100 dark:bg-yellow-900/50 border-l-4 border-yellow-500 text-yellow-700 dark:text-yellow-300 p-6 rounded-xl shadow-lg">
                    <p class="font-bold flex items-center gap-2 text-lg">
                        <i class="fa-solid fa-circle-info"></i> No Chapters Found
                    </p>
                    <p class="mt-1">Currently, there are no chapters available for this subject.</p>
                </div>
            @else

                {{-- 🌈 Responsive Grid --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                    @foreach($chapters as $chapter)
                        @php
                            // Define multiple vibrant gradient options for uncompleted chapters
                            $gradientStyles = [
                                ['bg' => 'from-purple-500 via-indigo-600 to-blue-700', 'border' => 'border-indigo-700', 'glow' => 'hover:shadow-[0_0_25px_rgba(79,70,229,0.8)]'],
                                ['bg' => 'from-pink-500 via-red-600 to-orange-700', 'border' => 'border-red-700', 'glow' => 'hover:shadow-[0_0_25px_rgba(236,72,153,0.8)]'],
                                ['bg' => 'from-sky-500 via-cyan-600 to-teal-700', 'border' => 'border-teal-700', 'glow' => 'hover:shadow-[0_0_25px_rgba(20,184,166,0.8)]'],
                                ['bg' => 'from-yellow-500 via-amber-600 to-orange-700', 'border' => 'border-amber-700', 'glow' => 'hover:shadow-[0_0_25px_rgba(251,191,36,0.8)]'],
                            ];

                            // Determine status (Assuming $chapter->is_read or similar exists)
                            $isRead = $chapter->is_read ?? (rand(0, 1) === 1); 

                            // Assign styles based on status
                            if ($isRead) {
                                $bgGradient = 'from-green-500 via-emerald-600 to-green-700'; // Completed Chapter (Green)
                                $borderColor = 'border-green-700';
                                $hoverGlow = 'hover:shadow-[0_0_25px_rgba(34,197,94,0.8)]';
                                $statusTagColor = 'bg-green-700/80';
                                $mainIconColor = 'text-white/90';
                            } else {
                                // Rotate through vibrant styles for uncompleted chapters
                                $index = $loop->index % count($gradientStyles);
                                $style = $gradientStyles[$index];
                                $bgGradient = $style['bg'];
                                $borderColor = $style['border'];
                                $hoverGlow = $style['glow'];
                                $statusTagColor = 'bg-indigo-600/80';
                                $mainIconColor = 'text-white/90';
                            }

                            $statusText = $isRead ? 'Chapter Completed' : 'Start Chapter';
                            $statusIcon = $isRead ? 'fa-solid fa-check-double' : 'fa-solid fa-arrow-right';
                            $statusTag = $statusTagColor . ' text-white';
                            $mainIcon = 'fa-solid fa-book-open'; // Icon representing a chapter
                        @endphp

                        <a href="{{ route('student.materials.topics', ['subject' => $subject->id, 'chapter' => $chapter->id]) }}" 
                        class="relative block rounded-2xl shadow-xl border-b-4 border-r-4 transition-all duration-300 transform hover:scale-[1.03] overflow-hidden {{ $hoverGlow }} {{ $borderColor }}">
                            
                            {{-- 🌈 Animated Background Layer --}}
                            <div class="absolute inset-0 bg-gradient-to-br {{ $bgGradient }} animate-gradient-x opacity-90"></div>
                            
                            {{-- 🔢 Chapter Number Circle --}}
                            <div class="absolute -top-4 -left-4 w-16 h-16 bg-white rounded-full flex items-center justify-center shadow-2xl border-4 {{ $borderColor }} z-20">
                                <span class="text-2xl font-black text-transparent bg-clip-text bg-gradient-to-r {{ $bgGradient }} drop-shadow-md">
                                    {{ $loop->iteration }}
                                </span>
                            </div>
                            
                            {{-- ✨ Overlay Content (Increased top padding to accommodate the number circle) --}}
                            <div class="relative z-10 p-6 sm:p-8 text-white pt-10">
                                
                                {{-- 🏷️ Title + Icon --}}
                                <div class="flex items-start justify-between mb-3">
                                    <h3 class="text-xl sm:text-2xl font-extrabold flex items-center gap-3 drop-shadow-md mt-4">
                                        <i class="{{ $mainIcon }} {{ $mainIconColor }}"></i>
                                        {{ $chapter->chapter_name }}
                                    </h3>
                                </div>

                                {{-- 📝 Description --}}
                                <p class="text-sm sm:text-base font-medium text-white/90 mb-4 line-clamp-2 drop-shadow-sm">
                                    {{ Str::limit($chapter->description ?? 'Explore all the fundamental and advanced topics within this chapter.', 80, '...') }}
                                </p>

                                {{-- Status Tag --}}
                                <div class="pt-3 border-t border-white/40 flex justify-end">
                                    <span class="text-xs sm:text-sm font-extrabold px-3 py-1 rounded-full {{ $statusTag }} flex items-center gap-2 shadow-lg hover:shadow-xl transition-shadow">
                                        @if(!$isRead)
                                            <i class="fa-solid fa-arrow-right-long text-white animate-pulse"></i>
                                        @endif
                                        {{ $statusText }}
                                        <i class="{{ $statusIcon }}"></i>
                                    </span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    {{-- 🌈 Gradient Animation CSS (Required for animate-gradient-x class) --}}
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