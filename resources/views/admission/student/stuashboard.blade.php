@extends('layouts.student')

@section('content')
<div class="space-y-10">

    {{-- Main Header Section --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center">
        <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight 
                   bg-indigo-600 dark:bg-indigo-800 text-white 
                   p-4 rounded-xl shadow-lg border-b-4 border-yellow-300 dark:border-yellow-500">
            <i class="fas fa-school mr-3 text-yellow-300 dark:text-yellow-500"></i> TEJAS INSTITUTE OF TECHNOLOGY
        </h2>
    </div>

    {{-- Success / Info Messages --}}
    @if(session('success'))
        <div class="p-4 text-sm text-green-800 rounded-xl bg-green-100 dark:bg-green-800 dark:text-green-100 font-semibold shadow-md border-l-4 border-green-500">
            <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
        </div>
    @elseif(session('info'))
        <div class="p-4 text-sm text-blue-800 rounded-xl bg-blue-100 dark:bg-blue-800 dark:text-blue-100 font-semibold shadow-md border-l-4 border-blue-500">
            <i class="fas fa-info-circle mr-2"></i> {{ session('info') }}
        </div>
    @endif

    @php
        $links = [
            [
                'title' => 'Profile', 
                'route' => route('student.stdview', $admissions->first()->id ?? '#'), 
                'icon' => 'fa-solid fa-user-circle', 
                'color' => 'bg-indigo-600',
                'hover_color' => 'hover:bg-indigo-700',
                'value' => 'View'
            ],
            [
                'title' => 'ID Card', 
                'route' => route('student.idcard'), 
                'icon' => 'fa-solid fa-id-card-clip', 
                'color' => 'bg-green-600',
                'hover_color' => 'hover:bg-green-700',
                'value' => 'Print'
            ],
            [
                'title' => 'MCQ Tests', 
                'route' => route('student.mcq.main'), 
                'icon' => 'fa-solid fa-clipboard-question', 
                'color' => 'bg-yellow-600',
                'hover_color' => 'hover:bg-yellow-700',
                'value' => 'Start Test'
            ],
            [
                'title' => 'Books Library', 
                'route' => route('student.books.index'), 
                'icon' => 'fa-solid fa-book-open', 
                'color' => 'bg-red-600',
                'hover_color' => 'hover:bg-red-700',
                'value' => 'Explore'
            ],
            [
                'title' => 'Study Materials', 
                'route' => route('student.materials.subjects'), 
                'icon' => 'fa-solid fa-layer-group', 
                'color' => 'bg-blue-600',
                'hover_color' => 'hover:bg-blue-700',
                'value' => 'PDF/VIDEO'
            ],
            [
                'title' => 'Attendance Reports', 
                'route' => route('student.dashboard'),
                'icon' => 'fa-solid fa-calendar-check', 
                'color' => 'bg-teal-600',
                'hover_color' => 'hover:bg-teal-700',
                'value' => '75%'
            ],
            [
                'title' => 'Fees & Payments', 
                'route' => route('student.dashboard'),
                'icon' => 'fa-solid fa-indian-rupee-sign', 
                'color' => 'bg-pink-600',
                'hover_color' => 'hover:bg-pink-700',
                'value' => 'Pay Now'
            ],
            [
                'title' => 'Updates & News', 
                'route' => route('student.dashboard'),
                'icon' => 'fa-solid fa-bullhorn', 
                'color' => 'bg-orange-600',
                'hover_color' => 'hover:bg-orange-700',
                'value' => 'Latest'
            ],
            [
                'title' => 'Result', 
                'route' => route('student.dashboard'),
                'icon' => 'fa-solid fa-chart-line', 
                'color' => 'bg-purple-600',
                'hover_color' => 'hover:bg-purple-700',
                'value' => 'Check'
            ],
            [
                'title' => 'Live Classes', 
                'route' => route('student.dashboard'),
                'icon' => 'fa-solid fa-video', 
                'color' => 'bg-cyan-600',
                'hover_color' => 'hover:bg-cyan-700',
                'value' => 'Join'
            ],
            [
                'title' => 'Doubts / Support', 
                'route' => route('student.dashboard'),
                'icon' => 'fa-solid fa-circle-question', 
                'color' => 'bg-gray-600',
                'hover_color' => 'hover:bg-gray-700',
                'value' => 'Ask'
            ],
        ];
    @endphp

    {{-- Grid of Hyperlink Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @foreach ($links as $link)
            <a href="{{ $link['route'] }}"
               class="{{ $link['color'] }} {{ $link['hover_color'] }}
                      p-5 rounded-2xl shadow-xl text-white 
                      flex flex-col justify-between h-36 
                      transition-all duration-300 transform hover:scale-[1.05] hover:ring-4 hover:ring-opacity-50 hover:ring-{{ explode('-', $link['color'])[1] }}-300 
                      dark:shadow-2xl dark:shadow-{{ explode('-', $link['color'])[1] }}-900/50">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-sm font-semibold opacity-90 uppercase tracking-wider mb-1">{{ $link['title'] }}</p>
                        <h3 class="text-3xl font-extrabold">{{ $link['value'] }}</h3>
                    </div>
                    <i class="{{ $link['icon'] }} text-4xl opacity-70 mt-1"></i>
                </div>
                <div class="flex justify-between items-center pt-2 border-t border-white/20">
                    <span class="text-xs opacity-80">{{ $link['title'] }} Module</span>
                    <i class="fas fa-arrow-right text-sm"></i>
                </div>
            </a>
        @endforeach

        {{-- ✅ Feedback / Testimonial Modal Trigger --}}
        <button 
            onclick="document.getElementById('feedbackModal').classList.remove('hidden')" 
            class="bg-rose-600 hover:bg-rose-700 p-5 rounded-2xl shadow-xl text-white flex flex-col justify-between h-36 
                   transition-all duration-300 transform hover:scale-[1.05] hover:ring-4 hover:ring-opacity-50 hover:ring-rose-300">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm font-semibold opacity-90 uppercase tracking-wider mb-1">Feedback</p>
                    <h3 class="text-3xl font-extrabold">Give</h3>
                </div>
                <i class="fa-solid fa-comment-dots text-4xl opacity-70 mt-1"></i>
            </div>
            <div class="flex justify-between items-center pt-2 border-t border-white/20">
                <span class="text-xs opacity-80">Feedback Module</span>
                <i class="fas fa-arrow-right text-sm"></i>
            </div>
        </button>
    </div>
</div>

{{-- ✅ Feedback Modal --}}
<div id="feedbackModal" class="hidden fixed inset-0 flex items-center justify-center bg-black bg-opacity-60 z-50">
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-2xl w-96 p-6 relative">
        <button onclick="document.getElementById('feedbackModal').classList.add('hidden')" 
                class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">
            <i class="fas fa-times"></i>
        </button>
        <h3 class="text-xl font-bold mb-4 text-gray-800 dark:text-white">Student Feedback</h3>

        <form action="{{ route('student.testimonial.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-semibold mb-1 text-gray-700 dark:text-gray-200">Rating</label>
                <select name="rating" class="w-full border rounded-lg p-2 dark:bg-gray-700 dark:border-gray-600">
                    <option value="5">⭐⭐⭐⭐⭐</option>
                    <option value="4">⭐⭐⭐⭐</option>
                    <option value="3">⭐⭐⭐</option>
                    <option value="2">⭐⭐</option>
                    <option value="1">⭐</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1 text-gray-700 dark:text-gray-200">Feedback</label>
                <textarea name="feedback" rows="3" class="w-full border rounded-lg p-2 dark:bg-gray-700 dark:border-gray-600" required></textarea>
            </div>

            <button type="submit" class="w-full bg-rose-600 hover:bg-rose-700 text-white font-semibold py-2 rounded-lg">
                Submit Feedback
            </button>
        </form>
    </div>
</div>
@endsection
