@extends('layouts.student')

@section('content')
<div class="container mx-auto py-6">
    <h1 class="text-3xl font-bold text-center text-indigo-700 mb-4">{{ $book->title }}</h1>
    <p class="text-center text-gray-600 mb-6">Book By Tejas Institute of Technology</p>

    <div id="loader" class="text-center p-10">Loading Book...</div>

    <div class="flip-book-container" style="display: none;">
        <div class="flip-book" id="flipBook"></div>

        <div id="controls" class="controls">
            <button id="prevBtn" class="btn" disabled>⬅ Prev</button>
            <span class="page-number-container">
                Page <input type="number" id="pageInput" class="border px-2 py-1 w-16 text-center" min="1" value="1"> of <span id="totalPages"></span>
            </span>
            <button id="goBtn" class="btn">Go</button>
            <button id="nextBtn" class="btn">Next ➡</button>
            <button id="fullscreenBtn" class="btn">⛶ Fullscreen</button>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.16.105/pdf.min.js"></script>
<script>
    pdfjsLib.GlobalWorkerOptions.workerSrc = `https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.16.105/pdf.worker.min.js`;
</script>

<audio id="flipSound" src="https://s3-us-west-2.amazonaws.com/s.cdpn.io/132585/page-flip.mp3" preload="auto"></audio>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const bookContainer = document.querySelector('.flip-book-container');
    const flipBook = document.getElementById('flipBook');
    const loader = document.getElementById('loader');
    // NOTE: The controls are now found *inside* the bookContainer, but this doesn't change the JS logic.
    const controls = document.getElementById('controls');
    
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    const goBtn = document.getElementById('goBtn');
    const pageInput = document.getElementById('pageInput');
    const totalPagesSpan = document.getElementById('totalPages');
    const fullscreenBtn = document.getElementById('fullscreenBtn');
    const flipSound = document.getElementById('flipSound');

    let pages = []; // This will store the page elements
    let currentPage = 0;
    let totalBookPages = 0;

    const pdfPath = "{{ asset('storage/' . $book->file_path) }}";

    async function renderBook() {
        try {
            const pdf = await pdfjsLib.getDocument(pdfPath).promise;
            totalBookPages = pdf.numPages;
            totalPagesSpan.textContent = totalBookPages;
            pageInput.max = totalBookPages;

            const totalSheets = Math.ceil(totalBookPages / 2);

            for (let i = 1; i <= totalBookPages; i += 2) {
                const pageElement = document.createElement('div');
                pageElement.classList.add('page');
                pageElement.style.zIndex = totalSheets - Math.floor(i / 2);
                
                const frontPage = document.createElement('div');
                frontPage.classList.add('page-content', 'front');
                await renderPdfPage(pdf, i, frontPage);
                pageElement.appendChild(frontPage);

                if (i + 1 <= totalBookPages) {
                    const backPage = document.createElement('div');
                    backPage.classList.add('page-content', 'back');
                    await renderPdfPage(pdf, i + 1, backPage);
                    pageElement.appendChild(backPage);
                }
                
                flipBook.appendChild(pageElement);
                pages.push(pageElement);
            }

            loader.style.display = 'none';
            // Changed to 'flex' to align controls below the book correctly
            bookContainer.style.display = 'flex'; 
            updateButtons();

        } catch (error) {
            console.error('Error loading PDF:', error);
            loader.textContent = 'Failed to load book.';
        }
    }

    async function renderPdfPage(pdf, pageNum, container) {
        const page = await pdf.getPage(pageNum);
        const viewport = page.getViewport({ scale: 1.5 });
        
        const canvas = document.createElement('canvas');
        const context = canvas.getContext('2d');
        canvas.height = viewport.height;
        canvas.width = viewport.width;

        container.appendChild(canvas);

        await page.render({ canvasContext: context, viewport: viewport }).promise;
    }
    
    function playFlipSound() {
        flipSound.currentTime = 0;
        flipSound.play();
    }

    function nextPage() {
        if (currentPage < pages.length) {
            const pageToFlip = pages[currentPage];
            pageToFlip.classList.add('flipped');
            pageToFlip.style.zIndex = pages.length + currentPage; 
            currentPage++;
            playFlipSound();
            updateButtons();
        }
    }

    function prevPage() {
        if (currentPage > 0) {
            currentPage--;
            const pageToUnflip = pages[currentPage];
            pageToUnflip.classList.remove('flipped');
            setTimeout(() => {
                pageToUnflip.style.zIndex = pages.length - currentPage;
            }, 500);
            playFlipSound();
            updateButtons();
        }
    }

    function goToPage() {
        const targetPageNum = parseInt(pageInput.value);
        if (isNaN(targetPageNum) || targetPageNum < 1 || targetPageNum > totalBookPages) {
            pageInput.value = currentPage * 2 + 1;
            return;
        }
        const targetSpreadIndex = Math.floor((targetPageNum - 1) / 2);
        const flipInterval = setInterval(() => {
            if (currentPage < targetSpreadIndex) {
                nextPage();
            } else if (currentPage > targetSpreadIndex) {
                prevPage();
            } else {
                clearInterval(flipInterval);
            }
        }, 300);
    }

    function updateButtons() {
        prevBtn.disabled = currentPage === 0;
        nextBtn.disabled = currentPage === pages.length;
        let displayedPage;
        if (currentPage === 0) {
            displayedPage = 1;
        } else if (currentPage === pages.length) {
            displayedPage = totalBookPages;
        } else {
            displayedPage = currentPage * 2;
        }
        pageInput.value = displayedPage;
    }
    
    prevBtn.addEventListener('click', prevPage);
    nextBtn.addEventListener('click', nextPage);
    goBtn.addEventListener('click', goToPage);
    fullscreenBtn.addEventListener('click', () => {
        const element = document.querySelector('.flip-book-container');
        if (document.fullscreenElement) {
            document.exitFullscreen();
        } else {
            element.requestFullscreen().catch(err => {
                alert(`Error attempting to enable full-screen mode: ${err.message} (${err.name})`);
            });
        }
    });

    renderBook();
});
</script>

<style>
/* Basic styles for layout and controls */
.controls {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 15px;
    margin-top: 20px;
    width: 100%; /* Ensure controls take up width */
}
.btn {
    padding: 8px 16px;
    background: #4f46e5;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.2s;
}
.btn:hover:not(:disabled) { background: #4338ca; }
.btn:disabled { background: #a5b4fc; cursor: not-allowed; }
.page-number-container {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #374151;
}

/* Flipbook Core Styles */
.flip-book-container {
    /* Changed to flex and column to handle book + controls layout */
    display: flex;
    flex-direction: column; 
    justify-content: center;
    align-items: center;
    padding: 20px;
}

.flip-book {
    width: 1000px;
    height: 700px;
    position: relative;
    perspective: 2500px;
}

.page {
    width: 50%;
    height: 100%;
    position: absolute;
    top: 0;
    right: 0;
    transform-origin: left center;
    transform-style: preserve-3d;
    transition: transform 1s cubic-bezier(0.65, 0, 0.35, 1);
}

.page-content {
    position: absolute;
    width: 100%;
    height: 100%;
    display: flex;
    justify-content: center;
    align-items: center;
    backface-visibility: hidden;
    background-color: white;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    border: 1px solid #e5e7eb;
}

.page-content canvas {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
}

.front { z-index: 1; }
.back { transform: rotateY(180deg); }
.page.flipped { transform: rotateY(-180deg); }

/* --- PROBLEM SOLVED: CSS for Fullscreen Mode --- */
/* This styles the container when it's fullscreen */
.flip-book-container:fullscreen {
    background-color: #f1f5f9; /* A light background instead of black */
    padding: 10px;
}
/* This resizes the book itself to fill the fullscreen view */
.flip-book-container:fullscreen .flip-book {
    width: 90vw;   /* Use viewport width */
    height: 85vh;  /* Use viewport height to leave space for controls */
}
/* This ensures the controls have some space in fullscreen */
.flip-book-container:fullscreen .controls {
    margin-top: 10px;
}

</style>
@endsection