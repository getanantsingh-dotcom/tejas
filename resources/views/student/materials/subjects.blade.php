@extends('layouts.student')

@section('content')

    <x-slot name="header">
        {{-- Font Awesome CDN link for icons --}}
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" xintegrity="sha512-SnH5WK+bZxgPHs44uWIX+LLMDJzLQQA1k84D51gTf9T1XpG+4I73+d753x+72d829929d6b63d7e5d8a0" crossorigin="anonymous" referrerpolicy="no-referrer" />
        
        {{-- Styled Header with Gradient and Icon --}}
        <h2 class="font-semibold text-2xl text-transparent bg-clip-text bg-gradient-to-r from-teal-500 to-cyan-500 dark:from-teal-300 dark:to-cyan-300 flex items-center gap-3">
            <i class="fa-solid fa-flask-vial text-teal-500"></i>
            <span>📘 Subjects Overview</span>
        </h2>
    </x-slot>

    <div class="py-8 sm:py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                @foreach($subjects as $subject)
                    @php
                        // 1. Define multiple vibrant gradient options
                        $gradientStyles = [
                            ['bg' => 'from-purple-500 via-indigo-600 to-blue-700', 'glow' => 'hover:shadow-[0_0_25px_rgba(79,70,229,0.8)]', 'iconColor' => 'text-indigo-200', 'buttonBg' => 'bg-indigo-700'],
                            ['bg' => 'from-pink-500 via-red-600 to-orange-700', 'glow' => 'hover:shadow-[0_0_25px_rgba(236,72,153,0.8)]', 'iconColor' => 'text-red-200', 'buttonBg' => 'bg-red-700'],
                            ['bg' => 'from-sky-500 via-cyan-600 to-teal-700', 'glow' => 'hover:shadow-[0_0_25px_rgba(20,184,166,0.8)]', 'iconColor' => 'text-teal-200', 'buttonBg' => 'bg-teal-700'],
                            ['bg' => 'from-yellow-500 via-amber-600 to-orange-700', 'glow' => 'hover:shadow-[0_0_25px_rgba(251,191,36,0.8)]', 'iconColor' => 'text-amber-200', 'buttonBg' => 'bg-amber-700'],
                        ];
                        
                        // Select style based on loop index
                        $style = $gradientStyles[$loop->index % count($gradientStyles)];
                        
                        // Assign icon based on name (basic heuristic)
                        $icon = 'fa-solid fa-book';
                        if (stripos($subject->subject_name, 'science') !== false || stripos($subject->subject_name, 'biology') !== false) {
                            $icon = 'fa-solid fa-microscope';
                        } elseif (stripos($subject->subject_name, 'math') !== false || stripos($subject->subject_name, 'calculator') !== false) {
                            $icon = 'fa-solid fa-calculator';
                        } elseif (stripos($subject->subject_name, 'history') !== false || stripos($subject->subject_name, 'social') !== false) {
                            $icon = 'fa-solid fa-globe-asia';
                        }
                    @endphp

                    {{-- Subject Card (Colorful Gradient Style) --}}
                    <div class="relative rounded-2xl shadow-xl transition-all duration-300 transform hover:scale-[1.03] overflow-hidden {{ $style['glow'] }}">
                        
                        {{-- 🌈 Animated Background Layer --}}
                        <div class="absolute inset-0 bg-gradient-to-br {{ $style['bg'] }} animate-gradient-x opacity-95"></div>
                        
                        {{-- ✨ Overlay Content --}}
                        <div class="relative z-10 p-6 sm:p-8 text-white">
                            
                            {{-- 🏷️ Icon and Title --}}
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-2xl sm:text-3xl font-extrabold drop-shadow-lg leading-tight">
                                    {{ $subject->subject_name }}
                                </h3>
                                {{-- Large Icon in corner --}}
                                <i class="{{ $icon }} text-5xl {{ $style['iconColor'] }} opacity-50 drop-shadow-lg ml-4"></i>
                            </div>

                            {{-- 📝 Description --}}
                            <p class="text-sm sm:text-base font-medium text-white/90 mb-6 line-clamp-3 drop-shadow-sm h-16">
                                {{ $subject->description ?? 'This subject covers fundamental concepts and advanced topics relevant to the curriculum.' }}
                            </p>

                            {{-- 🔗 View Chapters Button --}}
                            <a href="{{ route('student.materials.chapters', ['subject' => $subject->id]) }}" 
                               class="inline-flex items-center justify-center w-full py-3 px-4 text-base font-bold rounded-xl text-white transition-all duration-300 shadow-lg {{ $style['buttonBg'] }} hover:bg-white hover:text-gray-900 transform hover:scale-[1.02] border-2 border-white/30">
                                View Chapters 
                                <i class="fa-solid fa-arrow-right ml-3"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
            
            @if($subjects->isEmpty())
                <div class="bg-yellow-100 dark:bg-yellow-900/50 border-l-4 border-yellow-500 text-yellow-700 dark:text-yellow-300 p-6 rounded-xl shadow-lg mt-8">
                    <p class="font-bold flex items-center gap-2 text-lg">
                        <i class="fa-solid fa-circle-info"></i> No Subjects Found
                    </p>
                    <p class="mt-1">There are no subjects currently available in your curriculum.</p>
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