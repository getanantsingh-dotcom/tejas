@extends('layouts.student')

@section('content')
<div class="container mx-auto p-4 sm:p-6 lg:p-8">

    <!-- 🔹 Header Section -->
    <div class="flex flex-col sm:flex-row justify-between items-center mb-8 bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500 text-white p-5 rounded-2xl shadow-lg">
        <h2 class="text-3xl font-extrabold flex items-center gap-3 drop-shadow-md">
            <i class="fa-solid fa-user-graduate text-4xl"></i>
            Student Profile
        </h2>
        <a href="{{ route('student.dashboard') }}"
           class="mt-3 sm:mt-0 text-white/90 hover:text-yellow-200 text-sm font-semibold transition duration-300 ease-in-out">
            <i class="fa-solid fa-arrow-left mr-1"></i> Back to Dashboard
        </a>
    </div>

    <!-- 🔸 Main Profile Card -->
    <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-2xl p-6 md:p-10 border border-gray-200 dark:border-gray-700 transition duration-500 hover:shadow-indigo-500/50">
        <div class="flex flex-col lg:flex-row gap-8">

            <!-- 🖼️ Left Profile Section -->
            <div class="flex-shrink-0 flex flex-col items-center p-6 bg-gradient-to-br from-indigo-100 to-purple-100 dark:from-gray-700 dark:to-gray-800 rounded-2xl shadow-inner lg:w-1/3 border border-indigo-200/50">

                <!-- Profile Image -->
                <div class="relative w-48 h-48 rounded-full overflow-hidden shadow-2xl border-[6px] border-indigo-400 ring-4 ring-indigo-200/70 dark:border-indigo-600 dark:ring-indigo-800/50 transition duration-500 hover:scale-105 bg-white">
                    <img src="{{ $admission->photo ? asset('storage/'.$admission->photo) : 'https://ui-avatars.com/api/?name='.urlencode($admission->student_name).'&background=4F46E5&color=fff&size=200' }}"
                         alt="Profile Photo"
                         class="object-cover object-top w-full h-full">
                </div>

                <h3 class="mt-6 text-2xl font-bold text-gray-900 dark:text-white">{{ $admission->student_name }}</h3>
                <p class="text-md font-medium text-indigo-600 dark:text-indigo-400">{{ $admission->course->name ?? 'Course Not Assigned' }}</p>

                <div class="mt-6 w-full text-center">
                    <span class="inline-block px-4 py-1.5 text-sm font-semibold rounded-full bg-gradient-to-r from-emerald-400 to-green-500 text-white shadow-md">
                        <i class="fa-solid fa-clipboard-check mr-2"></i> Admitted
                    </span>
                </div>
            </div>

            <!-- 📘 Right Detail Section -->
            <div class="flex-1 lg:w-2/3">
                <div class="mb-6 border-b border-gray-300 dark:border-gray-700">
                    <ul class="flex flex-wrap text-sm font-semibold text-center" id="profileTabs" role="tablist">
                        <li class="mr-2">
                            <button class="tab-btn active-tab" id="details-tab" data-target="details">
                                <i class="fa-solid fa-address-card mr-2"></i> Personal Details
                            </button>
                        </li>
                        <li class="mr-2">
                            <button class="tab-btn" id="documents-tab" data-target="documents">
                                <i class="fa-solid fa-folder-open mr-2"></i> Documents
                            </button>
                        </li>
                    </ul>
                </div>

                <div id="profileTabContent">
                    <!-- 🟢 Personal Details -->
                    <div id="details" class="tab-content">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm">
                            @php
                                $details = [
                                    ['Form No', $admission->form_number ?? 'Not Generated', 'fas fa-hashtag'],
                                    ['Course Duration', $admission->course_duration, 'fas fa-clock'],
                                    ['Father’s Name', $admission->father_name, 'fas fa-male'],
                                    ['Mother’s Name', $admission->mother_name, 'fas fa-female'],
                                    ['DOB', \Carbon\Carbon::parse($admission->dob)->format('d M, Y'), 'fas fa-calendar-alt'],
                                    ['Gender', $admission->gender, 'fas fa-venus-mars'],
                                    ['Contact', $admission->contact, 'fas fa-phone'],
                                    ['Email', $admission->email, 'fas fa-envelope'],
                                    ['Aadhar No', $admission->aadhar_no, 'fas fa-id-card'],
                                    ['Apaar ID', $admission->apaar_id ?? 'N/A', 'fas fa-fingerprint'],
                                    ['Qualification', $admission->qualification . ' (' . $admission->passing_year . ')', 'fas fa-graduation-cap'],
                                    ['Admission Date', \Carbon\Carbon::parse($admission->created_at)->format('d M Y'), 'fas fa-user-plus'],
                                ];
                            @endphp

                            @foreach ($details as $detail)
                                <div class="p-4 bg-gradient-to-r from-indigo-50 to-purple-50 dark:from-gray-800 dark:to-gray-700 rounded-xl border-l-4 border-indigo-500 shadow hover:shadow-md transition">
                                    <p class="text-xs text-gray-500 dark:text-gray-400 flex items-center">
                                        <i class="{{ $detail[2] }} mr-2 text-indigo-500"></i> {{ $detail[0] }}
                                    </p>
                                    <p class="mt-1 text-base font-semibold text-gray-800 dark:text-gray-100">{{ $detail[1] }}</p>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-6 p-4 bg-gradient-to-r from-green-50 to-emerald-100 dark:from-gray-800 dark:to-gray-700 rounded-xl shadow-md border-l-4 border-green-500">
                            <p class="text-xs text-gray-600 dark:text-gray-400 flex items-center">
                                <i class="fas fa-map-marker-alt mr-2 text-green-600"></i> Full Address
                            </p>
                            <p class="mt-1 text-base font-medium text-gray-900 dark:text-gray-200">
                                {{ $admission->address }}, {{ $admission->locality }}, {{ $admission->district }},
                                {{ $admission->state }} - {{ $admission->pincode }}
                            </p>
                        </div>
                    </div>

                    <!-- 🟣 Documents -->
                    <div id="documents" class="tab-content hidden">
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                            @php
                                $documents = [
                                    ['Photo', $admission->photo],
                                    ['Signature', $admission->signature],
                                    ['Thumb Impression', $admission->thumb],
                                ];
                            @endphp

                            @foreach ($documents as $doc)
                                <div class="text-center p-5 bg-gradient-to-r from-indigo-50 to-purple-50 dark:from-gray-800 dark:to-gray-700 rounded-xl shadow-lg hover:shadow-xl transition">
                                    <p class="font-bold text-lg text-gray-800 dark:text-white mb-3">{{ $doc[0] }}</p>
                                    @if($doc[1])
                                        <div class="w-full h-44 mx-auto rounded-xl overflow-hidden border border-gray-200 dark:border-gray-700 shadow-inner mb-3">
                                            <img src="{{ asset('storage/'.$doc[1]) }}" class="object-contain w-full h-full hover:scale-105 transition duration-300" alt="{{ $doc[0] }}">
                                        </div>
                                        <a href="{{ asset('storage/'.$doc[1]) }}" target="_blank" class="text-sm font-semibold text-indigo-600 hover:text-purple-700 transition flex justify-center items-center gap-2">
                                            <i class="fa-solid fa-eye"></i> View
                                        </a>
                                    @else
                                        <div class="w-full h-44 flex items-center justify-center bg-gray-100 dark:bg-gray-700 rounded-xl mb-3">
                                            <p class="text-gray-500 dark:text-gray-400"><i class="fa-solid fa-file-excel mr-1"></i> Not Uploaded</p>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- 🧠 Tab Script -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const tabs = document.querySelectorAll('.tab-btn');
    const contents = document.querySelectorAll('.tab-content');

    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            tabs.forEach(t => t.classList.remove('active-tab'));
            contents.forEach(c => c.classList.add('hidden'));

            tab.classList.add('active-tab');
            const target = tab.dataset.target;
            document.getElementById(target).classList.remove('hidden');
        });
    });
});
</script>

<!-- 💅 Inline Styling for Tabs -->
<style>
.tab-btn {
    @apply inline-block px-4 py-2 border-b-2 border-transparent text-gray-500 dark:text-gray-400 hover:text-indigo-600 dark:hover:text-indigo-300 transition;
}
.active-tab {
    @apply text-indigo-600 dark:text-indigo-400 border-indigo-600 dark:border-indigo-400;
}
</style>
@endsection
