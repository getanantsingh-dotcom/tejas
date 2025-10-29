@extends('layouts.student')

@section('content')
<!-- 🟣 Preloader -->
<div id="preloader"
     class="fixed inset-0 bg-indigo-50/70 backdrop-blur-sm flex items-center justify-center z-[9999] transition-opacity duration-300">
    <div class="flex flex-col items-center">
        <div class="w-12 h-12 border-4 border-indigo-600 border-t-transparent rounded-full animate-spin"></div>
        <p class="mt-4 text-indigo-700 font-semibold text-lg">टेस्ट एनवायरनमेंट लोड हो रहा है...</p>
    </div>
</div>

<!-- 🟢 MCQ TEST ENVIRONMENT -->
<div id="main-content-area" class="min-h-[60vh]">
    <!-- Header -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-5 mb-6 sticky top-0 z-10 
                flex flex-col sm:flex-row justify-between items-center border-b-4 border-indigo-500 flex-wrap gap-3">

        <h2 class="text-xl sm:text-2xl font-extrabold text-gray-800 dark:text-white flex items-center gap-3">
            <i class="fa-solid fa-clipboard-check text-indigo-600"></i>
            सेट <span id="currentSetIndicator" class="text-indigo-600 dark:text-indigo-400 ml-2">{{ $setNumber ?? 1 }}</span>
        </h2>

        <div class="flex items-center gap-4 flex-wrap justify-center sm:justify-end">
            <div class="flex items-center font-bold text-lg bg-red-500/10 text-red-600 dark:text-red-400 
                        dark:bg-red-900/30 px-4 py-2 rounded-xl shadow-inner">
                <i class="fa-solid fa-hourglass-half mr-2 text-red-500"></i>
                शेष समय: <span id="timer" class="ml-2 font-mono text-xl">--:--</span>
            </div>

            <!-- ✅ Back to Main Page Button -->
            <a href="{{ route('student.mcq.main') }}"
               class="inline-flex items-center bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-4 py-2 rounded-lg 
                      font-semibold shadow hover:from-indigo-700 hover:to-purple-700 transition-all duration-300">
                <i class="fa-solid fa-arrow-left mr-2"></i> मुख्य पेज पर लौटें
            </a>
        </div>
    </div>

    @php $mcqs = $sets[$setNumber] ?? collect(); @endphp

    <div class="flex flex-col md:flex-row gap-6">
        <!-- ✅ Question Navigation (Scrollable Sidebar) -->
        <div class="md:w-1/4 bg-white dark:bg-gray-800 rounded-2xl p-5 shadow-lg border border-gray-200 dark:border-gray-700 
                    max-h-[calc(100vh-10rem)] overflow-y-auto sticky top-32">
            <h3 class="text-lg font-bold mb-4 text-gray-800 dark:text-white flex items-center justify-between">
                सवाल सूची
            </h3>
            <div id="questionNav" class="grid grid-cols-5 gap-3">
                @foreach($mcqs as $index => $mcq)
                    <button type="button" 
                            data-index="{{ $index }}"
                            class="question-nav-btn w-10 h-10 rounded-full flex items-center justify-center text-sm font-bold 
                                   bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-200 border-2 border-gray-300 hover:bg-indigo-100 
                                   transition">
                        {{ $index + 1 }}
                    </button>
                @endforeach
            </div>
            <div class="mt-6 space-y-2 text-sm">
                <div><span class="inline-block w-4 h-4 bg-green-500 rounded-full mr-2"></span> उत्तर दिया गया</div>
                <div><span class="inline-block w-4 h-4 bg-orange-500 rounded-full mr-2"></span> होल्ड पर</div>
                <div><span class="inline-block w-4 h-4 bg-white border rounded-full mr-2"></span> उत्तर नहीं दिया</div>
            </div>
        </div>

        <!-- ✅ Question Display -->
        <div class="w-full md:w-3/4 bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-xl border border-indigo-100 dark:border-gray-700 relative">
            <form method="POST" action="{{ route('student.mcqs.submitSet', $course->id) }}" id="mcqForm">
                @csrf
                <input type="hidden" name="set_number" value="{{ $setNumber }}">
                
                @foreach($mcqs as $index => $mcq)
                <div class="question-block {{ $index === 0 ? '' : 'hidden' }}" data-index="{{ $index }}">
                    <p class="text-lg font-bold text-gray-800 dark:text-white mb-4">
                        प्रश्न {{ $index + 1 }}: {{ $mcq->question }}
                    </p>
                    <div class="space-y-3">
                        @foreach(['a', 'b', 'c', 'd'] as $opt)
                            <label class="flex items-center p-3 rounded-lg border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 hover:bg-indigo-50 dark:hover:bg-indigo-900/30 transition cursor-pointer">
                                <input type="radio" name="answers[{{ $mcq->id }}]" value="{{ $opt }}" 
                                    class="mr-3 accent-indigo-600 answer-option">
                                <span class="text-gray-700 dark:text-gray-200">({{ strtoupper($opt) }}) {{ $mcq->{'option_'.$opt} }}</span>
                            </label>
                        @endforeach
                    </div>

                    <div class="flex justify-between mt-6">
                        <button type="button" class="hold-btn bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-lg shadow-md" data-index="{{ $index }}">
                            Hold
                        </button>
                        <div class="space-x-3">
                            @if($index > 0)
                                <button type="button" class="prev-btn bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded-lg" data-index="{{ $index }}">Previous</button>
                            @endif
                            @if($index < count($mcqs) - 1)
                                <button type="button" class="next-btn bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg" data-index="{{ $index }}">Next</button>
                            @else
                                <button type="submit" class="submit-btn bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg shadow-md">Submit Test</button>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener("DOMContentLoaded", function() {
    const preloader = document.getElementById('preloader');
    const timerEl = document.getElementById('timer');
    const questionBlocks = document.querySelectorAll('.question-block');
    const navButtons = document.querySelectorAll('.question-nav-btn');
    const holdButtons = document.querySelectorAll('.hold-btn');
    const answerInputs = document.querySelectorAll('.answer-option');
    const form = document.getElementById('mcqForm');
    const totalQuestions = {{ count($mcqs) }};
    let currentIndex = 0;
    let timeLeft = totalQuestions * 60; // ⏱ प्रत्येक सवाल = 1 मिनट

    // Hide preloader
    window.addEventListener('load', () => {
        preloader.style.opacity = '0';
        setTimeout(() => preloader.style.display = 'none', 300);
    });

    // Timer
    const timer = setInterval(() => {
        const m = Math.floor(timeLeft / 60);
        const s = timeLeft % 60;
        timerEl.textContent = `${m.toString().padStart(2, '0')}:${s.toString().padStart(2, '0')}`;
        if (timeLeft-- <= 0) {
            clearInterval(timer);
            alert("⏰ समय समाप्त! आपका टेस्ट अपने आप सबमिट हो जाएगा।");
            form.submit();
        }
    }, 1000);

    // Navigation
    function showQuestion(index) {
        questionBlocks.forEach(q => q.classList.add('hidden'));
        questionBlocks[index].classList.remove('hidden');
        currentIndex = index;
    }

    document.querySelectorAll('.next-btn').forEach(btn => {
        btn.addEventListener('click', e => showQuestion(parseInt(btn.dataset.index) + 1));
    });
    document.querySelectorAll('.prev-btn').forEach(btn => {
        btn.addEventListener('click', e => showQuestion(parseInt(btn.dataset.index) - 1));
    });
    navButtons.forEach(btn => {
        btn.addEventListener('click', e => showQuestion(parseInt(btn.dataset.index)));
    });

    // Answer selection color
    answerInputs.forEach(input => {
        input.addEventListener('change', function() {
            const index = [...questionBlocks].findIndex(q => q.contains(this));
            const btn = navButtons[index];
            btn.classList.remove('bg-white', 'bg-orange-500');
            btn.classList.add('bg-green-500', 'text-white');
        });
    });

    // Hold button
    holdButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const index = parseInt(this.dataset.index);
            const navBtn = navButtons[index];
            navBtn.classList.remove('bg-green-500');
            navBtn.classList.add('bg-orange-500', 'text-white');
        });
    });

    // ✅ Final Submit Confirmation Alert
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        if (confirm(" Do you really want to submit the test?\n\nOnce submitted, you will not be able to make any changes.")) {
            form.submit();
        } else {
            alert("Submission cancelled. You can continue your test.");
        }
    });

    showQuestion(0);
});
</script>
@endsection
