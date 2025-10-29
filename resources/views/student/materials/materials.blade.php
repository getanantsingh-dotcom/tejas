@extends('layouts.student')

@section('content')
    <x-slot name="header">
        {{-- Font Awesome CDN link for icons --}}
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" xintegrity="sha512-SnH5WK+bZxgPHs44uWIX+LLMDJzLQQA1k84D51gTf9T1XpG+4I73+d753x+72d829929d6b63d7e5d8a0" crossorigin="anonymous" referrerpolicy="no-referrer" />
        
        {{-- Styled Header with Gradient and Icon --}}
        <h2 class="font-semibold text-2xl text-transparent bg-clip-text bg-gradient-to-r from-purple-600 to-indigo-600 dark:from-purple-400 dark:to-indigo-400 flex items-center gap-3">
            <i class="fa-solid fa-layer-group text-purple-500"></i>
            <span>{{ $topic->name ?? 'Topic' }} - Study Materials</span>
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @forelse($materials as $material)
                    @php
                        // Determine icon and color based on material type
                        $icon = 'fa-solid fa-book'; // Default
                        $colorClass = 'gray'; 

                        // Determine primary color/icon based on material type and assign gradient
                        switch (strtolower($material->material_type)) {
                            case 'video':
                                $icon = 'fa-solid fa-video';
                                $colorClass = 'red';
                                $bgGradient = 'from-red-500 via-red-600 to-red-700';
                                break;
                            case 'pdf':
                                $icon = 'fas fa-file-pdf';
                                $colorClass = 'indigo';
                                $bgGradient = 'from-indigo-500 via-indigo-600 to-blue-700';
                                break;
                            case 'quiz':
                                $icon = 'fas fa-clipboard-question';
                                $colorClass = 'green';
                                $bgGradient = 'from-green-500 via-green-600 to-emerald-700';
                                break;
                            case 'link':
                                $icon = 'fas fa-external-link-alt';
                                $colorClass = 'blue';
                                $bgGradient = 'from-blue-500 via-blue-600 to-sky-700';
                                break;
                            default:
                                $bgGradient = 'from-gray-500 via-gray-600 to-gray-700';
                                break;
                        }

                        // Static Card Styling (Using gradient and hover glow)
                        $cardClasses = 'relative block rounded-2xl shadow-xl border-b-4 border-r-4 transition-all duration-300 transform hover:scale-[1.03] overflow-hidden border-{{ $colorClass }}-700 hover:shadow-[0_0_25px_rgba(255,255,255,0.5)]';
                            
                        // Check availability of specific content types for multi-icon display
                        $hasPdf = !empty($material->pdf_file);
                        $hasVideo = !empty($material->file_url);

                    @endphp

                    {{-- Material Card (Colorful Gradient Style) --}}
                    <a href="{{ route('student.materials.show', $material->id) }}" 
                        class="{{ $cardClasses }}">
                        
                        {{-- 🌈 Animated Background Layer --}}
                        <div class="absolute inset-0 bg-gradient-to-br {{ $bgGradient }} animate-gradient-x opacity-90"></div>
                        
                        {{-- ✨ Overlay Content --}}
                        <div class="relative z-10 p-6 sm:p-8 text-white">
                            
                            <div class="flex items-start justify-between mb-3">
                                {{-- Title --}}
                                <div class="flex-1">
                                    <h3 class="font-extrabold text-xl sm:text-2xl drop-shadow-md leading-snug">
                                        {{ $material->title }}
                                    </h3>
                                </div>
                                
                                {{-- Dynamic Icon(s): Show both PDF and Video icons if both are present --}}
                                <div class="flex gap-2 text-3xl ml-4 opacity-90 drop-shadow-md">
                                    @if ($hasPdf && $hasVideo)
                                        {{-- Multi-icon with white circle background for contrast --}}
                                        <i class="fas fa-file-pdf text-indigo-700 bg-white/90 p-2 rounded-full text-xl shadow-md" title="PDF Available"></i>
                                        <i class="fa-solid fa-video text-red-700 bg-white/90 p-2 rounded-full text-xl shadow-md" title="Video Available"></i>
                                    @else
                                        {{-- Display single primary icon based on material_type --}}
                                        <i class="{{ $icon }} bg-white/90 p-3 rounded-full text-{{ $colorClass }}-700 shadow-lg" title="{{ ucfirst($material->material_type) }}"></i>
                                    @endif
                                </div>
                            </div>

                            {{-- Type and Description --}}
                            <div class="mt-4 pt-4 border-t border-white/40">
                                <p class="text-sm font-semibold uppercase tracking-wider text-white flex items-center drop-shadow-sm">
                                    {{ ucfirst($material->material_type) }}
                                </p>
                                
                                @if(isset($material->description))
                                    <p class="text-white/90 text-sm mt-1 line-clamp-2 drop-shadow-sm">
                                        {{ $material->description }}
                                    </p>
                                @endif
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="col-span-full mt-4 bg-gray-100 dark:bg-gray-700 p-6 rounded-xl text-center">
                        <p class="text-gray-600 dark:text-gray-300 font-semibold">
                            <i class="fa-solid fa-ban mr-2"></i>
                            No study materials found for this topic.
                        </p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
    
    {{-- 🌈 Gradient Animation CSS (Copied from Topic List for consistency) --}}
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
