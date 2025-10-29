@extends('layouts.student')

@section('content')
<div class="container mx-auto p-4 sm:p-6 lg:p-8">
    <div class="flex flex-col sm:flex-row justify-between items-center mb-6 border-b pb-3 border-indigo-200 dark:border-indigo-700">
        <h1 class="text-3xl font-extrabold text-gray-900 dark:text-white flex items-center gap-2">
            <i class="fas fa-clipboard-check text-indigo-600"></i>
            MCQ Test Result
        </h1>

        <!-- ✅ Back to Main Page Button -->
        <a href="{{ route('student.mcq.main') }}" 
           class="mt-3 sm:mt-0 inline-flex items-center bg-gradient-to-r from-indigo-600 to-purple-600 
                  text-white px-4 py-2 rounded-lg font-semibold shadow hover:from-indigo-700 hover:to-purple-700 transition-all duration-300">
            <i class="fa-solid fa-arrow-left mr-2"></i> मुख्य पेज पर लौटें
        </a>
    </div>

    {{-- ✅ PHP Logic for Result Calculation --}}
    @php
        $correct_count = 0;
        $incorrect_count = 0;
        $not_answered = 0;
        $total_questions = count($results);

        foreach ($results as $res) {
            if ($res['selected_option'] === 'none' || $res['selected_option'] === null) {
                $not_answered++;
            } elseif ($res['is_correct']) {
                $correct_count++;
            } else {
                $incorrect_count++;
            }
        }

        $total_marks = $total_questions;
        $obtained_marks = $correct_count;
        $correct_percentage = $total_questions > 0 ? round(($correct_count / $total_questions) * 100) : 0;

        // 🎯 Determine performance category
        if ($correct_percentage >= 85) {
            $performance = ['Excellent', 'text-green-600', 'आपका प्रदर्शन शानदार है!'];
        } elseif ($correct_percentage >= 70) {
            $performance = ['Good', 'text-blue-600', 'अच्छा प्रदर्शन! थोड़ी और मेहनत करें।'];
        } elseif ($correct_percentage >= 50) {
            $performance = ['Average', 'text-yellow-600', 'औसत प्रदर्शन, सुधार की गुंजाइश है।'];
        } else {
            $performance = ['Poor', 'text-red-600', 'कमज़ोर प्रदर्शन, पुनः अभ्यास करें।'];
        }
    @endphp

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-10">
        {{-- ✅ Performance Summary --}}
        <div class="lg:col-span-2 bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-xl border-l-4 border-indigo-500">
            <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-4 flex items-center">
                <i class="fas fa-chart-line text-indigo-600 mr-3"></i> Performance Summary
            </h2>

            <div class="grid grid-cols-2 md:grid-cols-3 gap-4 text-center">
                <div class="p-3 bg-green-50 dark:bg-green-900/30 rounded-lg shadow">
                    <p class="text-3xl font-bold text-green-600 dark:text-green-400">{{ $correct_count }}</p>
                    <p class="text-sm text-green-700 dark:text-green-300">Correct Answers</p>
                </div>
                <div class="p-3 bg-red-50 dark:bg-red-900/30 rounded-lg shadow">
                    <p class="text-3xl font-bold text-red-600 dark:text-red-400">{{ $incorrect_count }}</p>
                    <p class="text-sm text-red-700 dark:text-red-300">Incorrect Answers</p>
                </div>
                <div class="p-3 bg-yellow-50 dark:bg-yellow-900/30 rounded-lg shadow">
                    <p class="text-3xl font-bold text-yellow-600 dark:text-yellow-400">{{ $not_answered }}</p>
                    <p class="text-sm text-yellow-700 dark:text-yellow-300">Not Answered</p>
                </div>
            </div>

            <div class="text-center mt-6">
                <p class="text-xl font-bold text-indigo-600 dark:text-indigo-400">
                    Score: {{ $obtained_marks }}/{{ $total_marks }} ({{ $correct_percentage }}%)
                </p>
                <p class="text-lg font-bold mt-2 {{ $performance[1] }}">
                    Performance: {{ $performance[0] }}
                </p>
                <p class="text-gray-600 dark:text-gray-300 italic">{{ $performance[2] }}</p>
            </div>
        </div>

        {{-- ✅ Pie Chart --}}
        <div class="bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-xl border-l-4 border-purple-500">
            <h2 class="text-xl font-bold text-gray-800 dark:text-white mb-4 text-center">Answer Distribution</h2>
            <div class="h-64 flex justify-center items-center">
                <canvas id="resultPieChart"></canvas>
            </div>
            <p class="text-center text-sm mt-4 text-gray-500 dark:text-gray-400">
                Correct: {{ $correct_count }} | Incorrect: {{ $incorrect_count }} | Not Answered: {{ $not_answered }}
            </p>
        </div>
    </div>

    {{-- ✅ Performance Criteria Info Box --}}
    <div class="mt-8 bg-indigo-50 dark:bg-indigo-900/20 border-l-4 border-indigo-600 rounded-2xl p-6 shadow-inner">
        <h3 class="text-lg font-bold text-indigo-700 dark:text-indigo-300 mb-3 flex items-center gap-2">
            <i class="fas fa-ranking-star text-indigo-600"></i>
            Performance Criteria (ग्रेडिंग मापदंड)
        </h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-sm font-semibold text-gray-700 dark:text-gray-200">
            <div class="flex items-center gap-2 bg-green-100 dark:bg-green-900/30 px-3 py-2 rounded-lg">
                <span class="inline-block w-3 h-3 rounded-full bg-green-600"></span>
                Excellent: ≥ 85%
            </div>
            <div class="flex items-center gap-2 bg-blue-100 dark:bg-blue-900/30 px-3 py-2 rounded-lg">
                <span class="inline-block w-3 h-3 rounded-full bg-blue-600"></span>
                Good: ≥ 70% &lt; 85%
            </div>
            <div class="flex items-center gap-2 bg-yellow-100 dark:bg-yellow-900/30 px-3 py-2 rounded-lg">
                <span class="inline-block w-3 h-3 rounded-full bg-yellow-500"></span>
                Average: ≥ 50% &lt; 70%
            </div>
            <div class="flex items-center gap-2 bg-red-100 dark:bg-red-900/30 px-3 py-2 rounded-lg">
                <span class="inline-block w-3 h-3 rounded-full bg-red-600"></span>
                Poor: &lt; 50%
            </div>
        </div>
    </div>

    {{-- ✅ Question-wise Review --}}
    <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-6 mt-10 flex items-center">
        <i class="fas fa-list-check text-indigo-600 mr-3"></i> Detailed Review
    </h2>

    <div class="space-y-4">
        @foreach($results as $res)
            @php
                $is_correct = $res['is_correct'];
                $is_answered = $res['selected_option'] !== 'none' && $res['selected_option'] !== null;
                $bg_color = !$is_answered ? 'bg-yellow-50 dark:bg-yellow-900/20' : ($is_correct ? 'bg-green-50 dark:bg-green-900/20' : 'bg-red-50 dark:bg-red-900/20');
                $border_color = !$is_answered ? 'border-yellow-500' : ($is_correct ? 'border-green-500' : 'border-red-500');
                $icon = !$is_answered ? 'fa-minus-circle text-yellow-600' : ($is_correct ? 'fa-check-circle text-green-600' : 'fa-times-circle text-red-600');
                $status_text = !$is_answered ? 'Not Answered' : ($is_correct ? 'Correct Answer' : 'Incorrect Answer');
            @endphp

            <div class="{{ $bg_color }} p-5 rounded-xl shadow-lg border-l-4 {{ $border_color }} transition hover:shadow-xl">
                <div class="flex items-start justify-between mb-3">
                    <p class="text-lg font-semibold text-gray-700 dark:text-gray-200">
                        <span class="text-indigo-600 dark:text-indigo-400 mr-1">Q{{ $loop->iteration }}:</span> {{ $res['mcq']->question }}
                    </p>
                    <div class="flex items-center text-md font-bold">
                        <i class="fas {{ $icon }} mr-2"></i>
                        <span class="{{ !$is_answered ? 'text-yellow-600 dark:text-yellow-400' : ($is_correct ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400') }}">
                            {{ $status_text }}
                        </span>
                    </div>
                </div>

                @if($is_answered)
                    <div class="pl-2 space-y-1 text-sm">
                        <p class="text-gray-600 dark:text-gray-400">
                            <span class="font-medium">Your Selection:</span> 
                            <span class="{{ $is_correct ? 'text-green-700 dark:text-green-300' : 'text-red-700 dark:text-red-300' }} font-bold">
                                ({{ strtoupper($res['selected_option']) }}) {{ $res['mcq']->{'option_'.strtolower($res['selected_option'])} }}
                            </span>
                        </p>
                        <p class="text-gray-800 dark:text-gray-100">
                            <span class="font-medium">Correct Answer:</span> 
                            <span class="font-bold text-indigo-700 dark:text-indigo-300">
                                ({{ strtoupper($res['correct_answer']) }}) {{ $res['mcq']->{'option_'.strtolower($res['correct_answer'])} }}
                            </span>
                        </p>
                    </div>
                @else
                    <p class="text-sm text-yellow-700 dark:text-yellow-300 italic pl-2">You did not attempt this question.</p>
                @endif
            </div>
        @endforeach
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>

<script>
    // 🔒 Disable browser back button navigation
    window.history.pushState(null, '', window.location.href);
    window.onpopstate = function() {
        window.history.pushState(null, '', window.location.href);
        alert("⚠️ आप पिछले पेज पर नहीं जा सकते। कृपया मुख्य पेज पर लौटें।");
    };

    // 📊 Chart
    document.addEventListener('DOMContentLoaded', function() {
        const correct = {{ $correct_count }};
        const incorrect = {{ $incorrect_count }};
        const notAnswered = {{ $not_answered }};

        const ctx = document.getElementById('resultPieChart').getContext('2d');
        new Chart(ctx, {
            type: 'pie',
            data: {
                labels: ['Correct', 'Incorrect', 'Not Answered'],
                datasets: [{
                    data: [correct, incorrect, notAnswered],
                    backgroundColor: [
                        'rgba(34, 197, 94, 0.85)',
                        'rgba(239, 68, 68, 0.85)',
                        'rgba(234, 179, 8, 0.85)'
                    ],
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            color: window.matchMedia('(prefers-color-scheme: dark)').matches ? '#d1d5db' : '#374151'
                        }
                    }
                }
            }
        });
    });
</script>
@endsection
