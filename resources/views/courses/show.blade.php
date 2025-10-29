@extends('layouts.nav')

@section('content')
@php
    use Illuminate\Support\Facades\Storage;
    use Illuminate\Support\Str;

    function file_url_or_storage($path) {
        if (empty($path)) return null;
        if (Str::startsWith($path, ['http://','https://'])) return $path;
        return Storage::url(ltrim(str_replace('\\','/',$path), '/'));
    }

    function get_embed_url($url) {
        if (empty($url)) return null;
        if (Str::contains($url, 'youtube.com') || Str::contains($url, 'youtu.be')) {
            $videoId = '';
            if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $url, $matches)) {
                $videoId = $matches[1];
            }
            if ($videoId) {
                return "https://www.youtube.com/embed/{$videoId}?autoplay=1&rel=0"; 
            }
        }
        return $url; 
    }
@endphp

{{-- ... (Hero Section and Feature Bar code remains here) ... --}}

<header class="py-8 mb-6 shadow-md bg-white">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <a href="{{ url()->previous() }}" class="inline-flex items-center text-sm font-medium text-blue-600 mb-4 hover:text-blue-800 transition">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Go Back
        </a>
        <div class="flex flex-col lg:flex-row items-center gap-6">
            <div class="lg:w-2/3">
                <h1 class="text-4xl lg:text-5xl font-extrabold text-gray-900 mb-2 leading-tight">{{ $course->name }}</h1>
                @if($course->short_desc)
                    <p class="text-lg text-gray-600">{{ $course->short_desc }}</p>
                @endif
            </div>
            <div class="lg:w-1/3 flex justify-center lg:justify-end">
                @if($banner = file_url_or_storage($course->banner_image ?? null))
                    <img src="{{ $banner }}" alt="{{ $course->name }}" class="w-full max-w-sm h-56 rounded-xl shadow-lg border-2 border-gray-100 object-cover"
                         onerror="this.onerror=null;this.src='https://placehold.co/800x224/1e40af/ffffff?text={{ rawurlencode($course->name) }}';">
                @endif
            </div>
        </div>
    </div>
</header>

<div class="bg-blue-600 py-3 mb-8 text-white shadow-lg">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 flex flex-wrap justify-center lg:justify-start gap-6 text-center lg:text-left text-sm font-medium">
        @if($course->duration)
            <span class="flex items-center"><i class="bi bi-clock-history text-yellow-300 mr-2 text-lg"></i> Duration: <strong class="ml-1">{{ $course->duration }}</strong></span>
        @endif
        @if($course->language)
            <span class="flex items-center"><i class="bi bi-translate text-yellow-300 mr-2 text-lg"></i> Language: <strong class="ml-1">{{ $course->language }}</strong></span>
        @endif
        @if($course->mode)
            <span class="flex items-center"><i class="bi bi-laptop text-yellow-300 mr-2 text-lg"></i> Mode: <strong class="ml-1">{{ ucfirst($course->mode) }}</strong></span>
        @endif
        @if($course->status)
            <span class="flex items-center">
                <span class="px-3 py-1 rounded-full text-xs font-bold 
                    {{ $course->status==='active' ? 'bg-green-400 text-gray-800' : ($course->status==='draft' ? 'bg-gray-500' : 'bg-red-500') }}">
                    {{ ucfirst($course->status) }}
                </span>
                @if($course->is_featured)
                    <span class="ml-2 px-3 py-1 rounded-full text-xs font-bold bg-yellow-400 text-gray-900">Featured 🏆</span>
                @endif
            </span>
        @endif
    </div>
</div>
{{-- END HERO/FEATURE --}}

{{-- 🎬 FULL SCREEN VIDEO MODAL CONTAINER --}}
<div class="container mx-auto px-4 sm:px-6 lg:px-8 pb-12" 
     x-data="{ 
        currentVideoUrl: null, 
        currentVideoTitle: 'Select a video from the curriculum', 
        modalOpen: false,
        isDragging: false,
        position: { x: 0, y: 0 }, 
        offset: { x: 0, y: 0 },

        getClientXY(event) {
            if (event.touches) {
                return { x: event.touches[0].clientX, y: event.touches[0].clientY };
            }
            return { x: event.clientX, y: event.clientY };
        },

        startDrag(event) {
            const { x, y } = this.getClientXY(event);
            this.isDragging = true;
            this.offset.x = x - this.position.x;
            this.offset.y = y - this.position.y;
        },
        doDrag(event) {
            if (!this.isDragging) return;
            const { x, y } = this.getClientXY(event);
            this.position.x = x - this.offset.x;
            this.position.y = y - this.offset.y;
        },
        stopDrag() {
            this.isDragging = false;
        },
        closeModal() {
            this.modalOpen = false; 
            this.currentVideoUrl = null; 
            this.isDragging = false;
            this.position = { x: 0, y: 0 }; 
        }
     }"
     @mouseup.window="stopDrag()"
     @mousemove.window="doDrag($event)"
     @touchend.window="stopDrag()"
     @touchmove.window="doDrag($event)">

    {{-- MODAL BACKDROP --}}
    <div x-show="modalOpen" 
         x-transition:enter="ease-out duration-300" 
         x-transition:enter-start="opacity-0" 
         x-transition:enter-end="opacity-100" 
         x-transition:leave="ease-in duration-200" 
         x-transition:leave-start="opacity-100" 
         x-transition:leave-end="opacity-0"
         @click="closeModal()" 
         class="fixed inset-0 bg-black bg-opacity-95 z-[9999] flex items-center justify-center p-4" 
         style="display: none;">
        
        {{-- DRAGGABLE MODAL CONTENT --}}
        <div @click.stop 
             @click.away="closeModal()" 
             x-bind:style="`transform: translate(calc(-50% + ${position.x}px), calc(-50% + ${position.y}px))`"
             :class="{'cursor-grabbing': isDragging}"
             class="fixed top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 
                    relative bg-gray-900 rounded-xl shadow-2xl w-full max-w-5xl transition-shadow duration-100 z-50">
             
            {{-- CLOSE BUTTON --}}
            <button @click="closeModal()" 
                    class="absolute -top-3 -right-3 p-2 bg-red-600 rounded-full text-white hover:bg-red-700 transition z-50 shadow-lg 
                           sm:p-3 sm:-top-5 sm:-right-5">
                <svg class="w-6 h-6 sm:w-8 sm:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>

            {{-- VIDEO TITLE / DRAG HANDLE --}}
            <h2 x-init="$el.style.cursor = 'grab'" 
                @mousedown.prevent="startDrag($event)"
                @touchstart.prevent="startDrag($event)"
                class="text-xl font-semibold pb-2 mb-3 text-white border-b border-gray-700 p-2 cursor-grab rounded-t-xl hover:bg-gray-800 transition">
                ▶️ Video: <span x-text="currentVideoTitle" class="text-yellow-400 font-normal"></span>
            </h2>

            {{-- VIDEO PLAYER --}}
            <div class="aspect-video w-full p-2">
                <template x-if="currentVideoUrl">
                    <iframe :src="currentVideoUrl" 
                            frameborder="0" 
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                            allowfullscreen 
                            class="w-full h-full rounded-lg bg-black">
                    </iframe>
                </template>
            </div>
        </div>
    </div>
    {{-- END MODAL STRUCTURE --}}

    {{-- MAIN CONTENT LAYOUT (Curriculum and Sidebar) --}}
    <div class="flex flex-col lg:flex-row gap-8">

        {{-- 📖 SCROLLABLE LEFT MAIN CONTENT --}}
        <div class="lg:w-2/3">

            {{-- About Section --}}
            @if($course->long_desc)
                <section class="mb-8 p-6 bg-white rounded-2xl border border-gray-100 shadow-md">
                    <h2 class="text-2xl font-bold border-b pb-2 mb-4 text-blue-600">✨ Course Overview</h2>
                    <div class="text-gray-700 description-content prose max-w-none text-base">{!! $course->long_desc !!}</div>
                </section>
            @endif

            {{-- 📚 Curriculum (SCROLLABLE) --}}
            <section class="mb-10">
                <h2 class="text-2xl font-bold border-b pb-2 mb-4 text-blue-600">📚 Detailed Curriculum</h2>

                <div class="space-y-3" x-data="{ openSubject: null }">
                @forelse($course->subjects as $subject)
                    <div class="rounded-xl border border-gray-200 shadow-sm overflow-hidden transition duration-300 hover:shadow-md">
                        {{-- Subject Header --}}
                        <div @click="openSubject = (openSubject === {{ $subject->id }} ? null : {{ $subject->id }})" 
                             class="flex justify-between items-center p-4 cursor-pointer bg-blue-50 hover:bg-blue-100 transition">
                            <h3 class="text-lg font-extrabold text-gray-800 flex items-center">
                                <i class="bi bi-book-half text-blue-600 mr-3 text-xl"></i> 
                                {{ $subject->subject_name }}
                            </h3>
                            <svg :class="openSubject === {{ $subject->id }} ? 'rotate-90' : 'rotate-0'" class="w-5 h-5 text-blue-600 transform transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </div>
                        
                        {{-- Subject Content --}}
                        <div x-show="openSubject === {{ $subject->id }}" x-collapse.duration.300ms>
                            <div class="p-0">
                                @if($subject->description)
                                    <div class="p-4 bg-gray-50 text-sm italic border-b border-gray-200 text-gray-600">{{ $subject->description }}</div>
                                @endif

                                {{-- Chapters --}}
                                <div class="divide-y divide-gray-100" x-data="{ openChapter: null }">
                                @forelse($subject->chapters as $k => $chapter)
                                    <div class="border-l-4 border-green-500/50">
                                        {{-- Chapter Header --}}
                                        <div @click="openChapter = (openChapter === {{ $chapter->id }} ? null : {{ $chapter->id }})" 
                                             class="flex justify-between items-center p-3 cursor-pointer bg-white hover:bg-gray-50 transition">
                                            <h4 class="font-semibold text-gray-800 flex items-center text-base">
                                                <i class="bi bi-folder-fill text-green-600 mr-3 text-lg"></i>
                                                Chapter {{ $k + 1 }}: {{ $chapter->chapter_name }}
                                            </h4>
                                            <svg :class="openChapter === {{ $chapter->id }} ? 'rotate-90' : 'rotate-0'" class="w-4 h-4 text-green-600 transform transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                        </div>
                                        
                                        {{-- Chapter Content --}}
                                        <div x-show="openChapter === {{ $chapter->id }}" x-collapse.duration.300ms>
                                            <div class="p-3 bg-gray-100">

                                                {{-- Topics --}}
                                                <div class="space-y-1" x-data="{ openTopic: null }">
                                                @forelse($chapter->topics as $l => $topic)
                                                    <div class="border-l-2 border-indigo-400/50 pl-3">
                                                        {{-- Topic Header --}}
                                                        <div @click.stop="openTopic = (openTopic === {{ $topic->id }} ? null : {{ $topic->id }})" 
                                                             class="flex justify-between items-center py-2 cursor-pointer hover:bg-gray-200/50 rounded-sm pr-2" 
                                                             @click.prevent>
                                                            <h5 class="text-sm font-bold text-gray-700 flex items-center">
                                                                <i class="bi bi-check-circle-fill text-indigo-500 mr-3 text-sm"></i>
                                                                {{ $l + 1 }}. {{ $topic->topic_name }}
                                                            </h4>
                                                            <svg :class="openTopic === {{ $topic->id }} ? 'rotate-90' : 'rotate-0'" class="w-3 h-3 text-indigo-500 transform transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                                        </div>
                                                        
                                                        {{-- Study Materials --}}
                                                        <div x-show="openTopic === {{ $topic->id }}" x-collapse.duration.300ms @click.stop>
                                                            <div class="pt-2 pb-1 pl-6 text-xs text-gray-600 bg-white rounded-b-md border border-gray-100">
                                                                <div class="font-semibold mb-2 text-gray-500 border-b pb-1">Resources:</div>
                                                                
                                                                <div class="space-y-1">
                                                                @forelse($topic->studyMaterials as $mat)
                                                                    <div class="flex justify-between items-center p-2 rounded hover:bg-gray-50 transition">
                                                                        <span class="text-gray-700 font-medium text-sm">{{ $mat->title }}</span>
                                                                        <div class="flex items-center space-x-2">
                                                                            
                                                                            {{-- ⭐ PDF NOTES ICON (UPDATED) --}}
                                                                            @php
                                                                                $pdfUrl = file_url_or_storage($mat->pdf_file ?? null);
                                                                            @endphp
                                                                            @if($mat->pdf_file && $pdfUrl)
                                                                                <a href="{{ $pdfUrl }}" target="_blank" 
                                                                                   class="text-purple-600 hover:text-purple-800 transition" 
                                                                                   @click.stop title="View PDF Notes">
                                                                                    <i class="bi bi-file-earmark-pdf-fill text-2xl"></i> {{-- Bigger PDF icon --}}
                                                                                </a>
                                                                            @endif
                                                                            
                                                                            {{-- ⭐ Video Player Icon (UPDATED) --}}
                                                                            @php
                                                                                $videoEmbedUrl = get_embed_url($mat->file_url); 
                                                                            @endphp
                                                                            @if($videoEmbedUrl)
                                                                                <a href="#" 
                                                                                    class="text-red-600 hover:text-red-800 transition" 
                                                                                    @click.prevent.stop="
                                                                                        currentVideoUrl='{!! e($videoEmbedUrl) !!}'; 
                                                                                        currentVideoTitle='{!! e($mat->title) !!}'; 
                                                                                        modalOpen=true; 
                                                                                    " title="Play Video">
                                                                                    <i class="bi bi-play-circle-fill text-2xl"></i> {{-- Bigger Play icon --}}
                                                                                </a>
                                                                            @endif
                                                                        </div>
                                                                    </div>
                                                                @empty
                                                                    <div class="italic text-gray-500 p-2">No materials found for this topic.</div>
                                                                @endforelse
                                                                </div>

                                                            </div>
                                                        </div>
                                                    </div>
                                                @empty
                                                    <div class="p-3 text-gray-500">No topics found in this chapter.</div>
                                                @endforelse
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="p-4 text-gray-500">No chapters found for this subject.</div>
                                @endforelse
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="p-6 bg-blue-100 text-blue-700 rounded-xl shadow-md border border-blue-200">
                        <i class="bi bi-info-circle mr-2"></i> Detailed Curriculum will be published soon.
                    </div>
                @endforelse
                </div>
            </section>
        </div>
        {{-- END SCROLLABLE LEFT MAIN CONTENT --}}

        {{-- 🎯 SIDEBAR --}}
        <div class="lg:w-1/3">
            <div class="sticky top-20"> 
                <div class="bg-gradient-to-br from-blue-700 to-indigo-600 p-6 mb-8 rounded-2xl shadow-xl text-white text-center">
                    <h3 class="text-2xl font-bold mb-4">Enroll Today & Start Learning!</h3>
                    @php $final = $course->offer_price ?? $course->price; @endphp
                    @if($final)
                        <div class="mb-6">
                            @if($course->offer_price && $course->offer_price < $course->price)
                                <div class="text-sm opacity-80"><del>₹{{ number_format($course->price) }}</del></div>
                                <span class="text-5xl font-extrabold text-yellow-300">₹{{ number_format($final) }}</span>
                                <div class="text-xs bg-red-600 text-white px-3 py-1 mt-2 inline-block rounded-full font-bold shadow-md">Limited Time Offer!</div>
                            @else
                                <span class="text-5xl font-extrabold">₹{{ number_format($final) }}</span>
                            @endif
                        </div>
                    @else
                        <div class="text-xl font-bold">Contact for Pricing</div>
                    @endif

                    <div class="flex flex-col space-y-3">
                        <a href="{{ route('admission.create') }}" class="py-3 bg-yellow-400 text-gray-900 font-extrabold rounded-lg shadow-lg hover:bg-yellow-500 transition transform hover:scale-[1.01]">
                            <i class="bi bi-rocket-takeoff mr-2"></i> Enroll Now
                        </a>
                        <a href="{{ route('inquiry.form') }}" class="py-3 border-2 border-white text-white font-semibold rounded-lg hover:bg-white hover:text-blue-700 transition">
                            <i class="bi bi-question-circle mr-2"></i> Ask a Question
                        </a>
                    </div>

                    @if($course->emi_available)
                        <div class="text-yellow-300 text-xs mt-4 font-medium">
                            <i class="bi bi-credit-card-2-back"></i> Easy EMI options available!
                        </div>
                    @endif
                </div>
            </div>
        </div>
        {{-- END SIDEBAR --}}

    </div>
</div>

@endsection