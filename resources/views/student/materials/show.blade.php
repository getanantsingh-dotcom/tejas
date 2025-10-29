@extends('layouts.student')
@section('content')
    <x-slot name="header">
        {{-- ✅ FIX: Font Awesome CDN link added to ensure icons load correctly --}}
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" xintegrity="sha512-SnH5WK+bZxgPHs44uWIX+LLMDJzLQQA1k84D51gTf9T1XpG+4I73+d753x+72d82992982d6b63d7e5d8a0" crossorigin="anonymous" referrerpolicy="no-referrer" />
        
        <h2 class="font-semibold text-2xl text-transparent bg-clip-text bg-gradient-to-r from-purple-600 to-indigo-600 dark:from-purple-400 dark:to-indigo-400 flex items-center gap-3">
            <i class="fa-solid fa-book-open-reader"></i>
            <span>{{ $material->title ?? 'Media Viewer' }}</span>
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- 📝 Description --}}
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 mb-8">
                <h3 class="font-bold text-xl text-gray-800 dark:text-white mb-2">Description</h3>
                <p class="text-gray-600 dark:text-gray-400 text-base leading-relaxed">
                    {{ $material->description ?? 'No description available.' }}
                </p>
            </div>

            {{-- 📚 Main Grid --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

                {{-- 🎥 YouTube Player --}}
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden transition-all flex flex-col">
                    <div class="bg-gray-800 p-3 flex justify-between items-center">
                        <h2 class="text-white font-semibold">
                            <i class="fab fa-youtube mr-2 text-red-500"></i> YouTube Player
                        </h2>
                    </div>

                    <div class="p-4 flex-1 flex flex-col justify-start">
                        @php
                            $url = trim($material->file_url ?? '');
                            $embedUrl = '';
                            if (str_contains($url, 'list=')) {
                                preg_match('/[?&]list=([^&]+)/', $url, $matches);
                                $playlistId = $matches[1] ?? '';
                                $embedUrl = "https://www.youtube.com/embed/videoseries?list=" . $playlistId;
                            } elseif (preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $url, $match)) {
                                $embedUrl = "https://www.youtube.com/embed/" . $match[1];
                            }
                        @endphp

                        <div id="video-container" class="relative w-full bg-black rounded-lg overflow-hidden video-responsive max-h-[900px]">
                            @if($embedUrl)
                                <iframe 
                                    id="youtube-frame"
                                    src="{{ $embedUrl }}?rel=0&showinfo=0"
                                    class="absolute top-0 left-0 w-full h-full border-0 rounded-lg"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                    allowfullscreen>
                                </iframe>
                            @else
                                <div class="bg-gray-200 w-full h-full flex items-center justify-center text-gray-500">
                                    No YouTube video available.
                                </div>
                            @endif
                        </div>

                        {{-- Fullscreen Button BELOW video --}}
                        <div class="flex justify-center mt-4">
                            <button id="video-fullscreen-btn" 
                                class="bg-gray-900 text-white px-5 py-2 rounded-lg text-sm flex items-center gap-2 hover:bg-gray-700 transition-all">
                                <i class="fa-solid fa-expand"></i> Video Fullscreen
                            </button>
                        </div>
                    </div>
                </div>

                {{-- 📄 PDF Reader --}}
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden transition-all flex flex-col" id="pdf-section">
                    <div class="bg-gray-800 p-3 flex justify-between items-center drag-handle">
                        <h2 class="text-white font-semibold">
                            <i class="fas fa-file-pdf mr-2 text-red-500"></i> PDF Reader
                        </h2>
                    </div>

                    {{-- ✅ STRUCTURAL CHANGE: Added ID to make fullscreen scrolling target easier --}}
                    <div class="p-4 flex-1 flex flex-col" id="pdf-content-wrapper"> 
                        @php
                            $pdfUrl = !empty($material->pdf_file) ? asset('storage/' . $material->pdf_file) : '';
                        @endphp

                        @if($pdfUrl)
                            <div class="mb-4 flex items-center justify-between">
                                <div class="flex items-center space-x-2">
                                    {{-- ICON & TEXT: Previous Button --}}
                                    <button id="prev-page" class="bg-gray-200 hover:bg-gray-300 px-3 py-2 rounded-lg transition-all text-sm flex items-center gap-1" disabled>
                                        <i class="fas fa-arrow-left"></i> 
                                    </button>
                                    <span id="page-num" class="font-medium text-gray-700 dark:text-gray-300">Page: 0/0</span>
                                    {{-- ICON & TEXT: Next Button --}}
                                    <button id="next-page" class="bg-gray-200 hover:bg-gray-300 px-3 py-2 rounded-lg transition-all text-sm flex items-center gap-1" disabled>
                                         <i class="fas fa-arrow-right"></i>
                                    </button>
                                </div>
                                
                                <div class="flex items-center space-x-3">
                                    <div class="flex items-center">
                                        <input type="range" id="zoom-slider" min="50" max="200" value="100" class="w-20 sm:w-24">
                                        <span id="zoom-value" class="text-sm ml-1 text-gray-700 dark:text-gray-300">100%</span>
                                    </div>
                                    
                                    {{-- ICON & TEXT: Fullscreen Button --}}
                                    <button id="pdf-fullscreen-btn" 
                                        class="bg-indigo-600 text-white px-3 py-2 rounded-lg text-sm hover:bg-indigo-700 transition-all flex items-center gap-1"
                                        title="PDF Fullscreen">
                                        <i class="fa-solid fa-expand"></i>
                                    </button>
                                </div>
                            </div>

                            {{-- PDF Viewer Container --}}
                            <div class="pdf-container relative flex-grow w-full" style="height:1000px;" id="pdf-viewer">
                                <canvas id="pdf-canvas"></canvas>
                                <div id="loading-message" class="absolute inset-0 flex items-center justify-center bg-gray-500/20 text-white font-semibold hidden">
                                    Loading PDF...
                                </div>
                            </div>
                        @else
                            <div class="bg-gray-200 w-full h-[400px] flex items-center justify-center text-gray-500">
                                No PDF available.
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- 🚫 Fallback --}}
            @if(empty($material->file_url) && empty($material->pdf_file))
                <div class="mt-8 bg-yellow-100 dark:bg-yellow-900/50 border-l-4 border-yellow-500 text-yellow-700 dark:text-yellow-300 p-4 rounded-lg">
                    <p class="font-bold flex items-center gap-2">
                        <i class="fa-solid fa-triangle-exclamation"></i> No Material Found
                    </p>
                    <p>No video or PDF available for this material.</p>
                </div>
            @endif
        </div>
    </div>

    {{-- Scripts --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.12.313/pdf.min.js"></script>
    <script>
        pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.12.313/pdf.worker.min.js';
        const pdfUrl = @json($pdfUrl ?? '');
        
        let pdfDoc = null, pageNum = 1, scale = 1.0;
        const canvas = document.getElementById('pdf-canvas');
        const ctx = canvas ? canvas.getContext('2d') : null;
        
        const pageNumSpan = document.getElementById('page-num');
        const prevPageBtn = document.getElementById('prev-page');
        const nextPageBtn = document.getElementById('next-page');
        const loadingMessage = document.getElementById('loading-message');
        const pdfViewer = document.getElementById('pdf-viewer'); // pdf-container
        const pdfSection = document.getElementById('pdf-section'); // main PDF block
        // ✅ NEW: Targeting the wrapper for better height control in fullscreen
        const pdfContentWrapper = document.getElementById('pdf-content-wrapper');


        if (pdfUrl && pdfViewer) {
            loadingMessage.classList.remove('hidden');
            
            pdfjsLib.getDocument(pdfUrl).promise.then(function(pdfDoc_) {
                pdfDoc = pdfDoc_;
                loadingMessage.classList.add('hidden');
                renderPage(1);
            }).catch(error => {
                loadingMessage.textContent = 'Error loading PDF.';
                console.error("PDF loading error:", error);
            });
        }

        function updateNavButtons() {
            if (!pdfDoc) return;
            // Previous button is enabled if pageNum is greater than 1
            prevPageBtn.disabled = pageNum <= 1;
            // Next button is enabled if pageNum is less than total pages
            nextPageBtn.disabled = pageNum >= pdfDoc.numPages;
            pageNumSpan.textContent = `Page: ${pageNum}/${pdfDoc.numPages}`;
        }

        function renderPage(num) {
            pageNum = num; // Update global pageNum here
            pdfDoc.getPage(num).then(function(page) {
                const viewport = page.getViewport({ scale });
                
                // Set canvas size based on viewport
                canvas.height = viewport.height;
                canvas.width = viewport.width;

                // Adjust canvas display size to fit container width
                const containerWidth = pdfViewer.offsetWidth;
                const canvasRatio = viewport.height / viewport.width;
                
                canvas.style.width = '100%';
                canvas.style.height = `${containerWidth * canvasRatio}px`;
                
                page.render({ canvasContext: ctx, viewport });
                updateNavButtons();
            });
        }

        // Page Navigation Event Listeners (already fixed)
        prevPageBtn?.addEventListener('click', () => { 
            if (pageNum > 1) {
                renderPage(pageNum - 1);
            }
        });

        nextPageBtn?.addEventListener('click', () => { 
            if (pageNum < pdfDoc.numPages) {
                renderPage(pageNum + 1);
            }
        });
        
        document.getElementById('zoom-slider')?.addEventListener('input', e => {
            scale = e.target.value / 100;
            document.getElementById('zoom-value').textContent = `${e.target.value}%`;
            if (pdfDoc) renderPage(pageNum);
        });
        
        // 🎬 Video Fullscreen
        const videoFullscreenBtn = document.getElementById('video-fullscreen-btn');
        const videoContainer = document.getElementById('video-container');
        videoFullscreenBtn?.addEventListener('click', () => {
            if (!document.fullscreenElement) videoContainer.requestFullscreen?.();
            else document.exitFullscreen?.();
        });

        // 📰 PDF Fullscreen
        const pdfFullscreenBtn = document.getElementById('pdf-fullscreen-btn');
        pdfFullscreenBtn?.addEventListener('click', () => {
            if (!document.fullscreenElement) {
                pdfSection.requestFullscreen?.();
            } else {
                document.exitFullscreen?.();
            }
        });

        // Event listener to revert size when exiting fullscreen via ESC key
        document.addEventListener('fullscreenchange', () => {
            if (!document.fullscreenElement && pdfSection) {
                 // Revert to original height when exiting fullscreen
                pdfViewer.style.height = '1000px'; 
            } else if (document.fullscreenElement === pdfSection) {
                // Remove inline height when entering fullscreen to let CSS handle it
                pdfViewer.style.height = ''; 
            }
        });


        // Disable print/save
        document.addEventListener('contextmenu', e => e.preventDefault());
        document.addEventListener('keydown', e => {
            if ((e.ctrlKey || e.metaKey) && ['s','p'].includes(e.key.toLowerCase())) {
                e.preventDefault(); 
                console.error('This action (Save/Print) is disabled.');
            }
        });
    </script>

    <style>
        /* 🎯 PERFECT FIX: This CSS class ensures a 16:9 aspect ratio */
        .video-responsive {
            position: relative;
            /* 9 / 16 = 0.5625 = 56.25% (Guarantees 16:9 aspect ratio based on width) */
            padding-bottom: 56.25%; 
            height: 0;
            overflow: hidden; /* important for iframe */
        }

        .video-responsive iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }

        /* Fullscreen Styles for PDF */
        #pdf-section:-webkit-full-screen { background-color: var(--color-gray-900, #1f2937); padding: 10px; }
        #pdf-section:-moz-full-screen { background-color: var(--color-gray-900, #1f2937); padding: 10px; }
        #pdf-section:-ms-fullscreen { background-color: var(--color-gray-900, #1f2937); padding: 10px; }
        #pdf-section:fullscreen { 
            background-color: var(--color-gray-900, #1f2937); /* Dark background in fullscreen */
            padding: 10px;
            display: flex;
            flex-direction: column;
            overflow-y: hidden; /* Prevent the entire fullscreen element from scrolling */
        }
        
        /* ✅ SCROLLING FIX PART 1: Ensure the content wrapper takes all available space */
        #pdf-section:fullscreen #pdf-content-wrapper {
            height: 100% !important; 
            min-height: 0;
            flex: 1; /* Make sure it grows to fill the height */
            /* The element itself is already flex flex-col */
        }
        
        /* ✅ SCROLLING FIX PART 2: Ensure the PDF viewer container scrolls */
        #pdf-section:fullscreen .pdf-container {
            height: auto !important; /* Let flex control height */
            min-height: 0; /* CRUCIAL: Allows flex children to scroll */
            flex-grow: 1; /* Take all remaining vertical space */
            overflow-y: auto; /* Re-enable scrolling specifically for the PDF content */
            overflow-x: hidden; /* Prevent horizontal scroll */
        }


        /* Existing Styles */
        /* Updated to use flex for better fullscreen handling */
        .pdf-container { 
            overflow-y: auto; 
            border: 1px solid #e5e7eb; 
            background: #f9fafb; 
            /* Ensure it respects container's height */
            height: 100%;
        } 
        #pdf-canvas { 
            width: 100%; 
            height: auto; 
            box-shadow: 0 4px 6px rgba(0,0,0,0.1); 
        }
        #video-fullscreen-btn i { font-size: 14px; }
    </style>
@endsection
