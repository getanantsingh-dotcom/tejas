<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>ID Cards PDF - Tejas Institute</title>

    <!-- ✅ Tailwind CSS CDN (works fine on your setup) -->
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@3.4.4/dist/tailwind.min.css" rel="stylesheet">
    
    <style>
        
        body {
            background: #fff;
            font-family: 'Poppins', sans-serif;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
            margin: 0;
            padding: 0;
        }

        @page {
            size: A4 landscape;
            margin: 15px;
        }

        .page {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            align-items: flex-start;
            gap: 14px;
            width: 100%;
            padding: 20px;
        }

        .id-card {
            page-break-inside: avoid;
        }

        /* Background Shape Art */
        .shape-art-bg {
            position: relative;
            z-index: 10;
            overflow: hidden;
            background-color: #ffffff;
        }
        .shape-art-bg::before {
            content: '';
            position: absolute;
            bottom: -50px;
            left: -50px;
            width: 70%;
            height: 70%;
            z-index: -1;
            opacity: 0.2;
            background: radial-gradient(circle, #6366F1 0%, transparent 70%);
            border-radius: 50%;
        }
        .shape-art-bg::after {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 100%;
            height: 100%;
            z-index: -2;
            opacity: 0.1;
            background-image: repeating-linear-gradient(
                45deg,
                transparent,
                transparent 40px,
                #1E3A8A 40px,
                #1E3A8A 41px
            );
            background-size: 100% 100%;
        }
    </style>
</head>
<body>

    <div class="page">
        @foreach($students as $student)
            @php
                $course = optional($student->course)->name ?? '—';
                $photoPath = public_path('storage/' . $student->photo);
                $photo  = file_exists($photoPath) ? $photoPath : public_path('logo.png');
                $rollNo = $student->form_number ?? 'N/A';
                $year   = date('Y', strtotime($student->created_at));
            @endphp

            <!-- Each ID Card -->
            <div class="id-card bg-white w-[3.375in] h-[2.125in] rounded-xl shadow-lg overflow-hidden relative shape-art-bg border border-gray-300 text-[10px] font-sans mx-auto">

                <!-- Header -->
                <div class="bg-gradient-to-r from-blue-900 to-indigo-600 text-white flex items-center justify-between px-2 py-1 shadow-md relative">
                    <!-- Left: Logo -->
                    <div class="flex items-center gap-2">
                        <img src="{{ public_path('logo.png') }}" alt="Logo"
                             style="width:28px; height:28px; background:#fff; border-radius:5px; border:1px solid #ccc; padding:2px;">
                    </div>

                    <!-- Center: Institute Info -->
                    <div class="text-center flex-1">
                        <h1 class="text-[11px] font-extrabold uppercase tracking-wide leading-tight"
                            style="font-family:'Times New Roman',serif;font-style:italic;letter-spacing:0.7px;">
                            Tejas Institute of Technology
                        </h1>
                        <p class="text-[8px] leading-tight text-gray-100">
                            Sikiya, Chhitepatti Sultanpur (U.P.) – 228131
                        </p>
                    </div>

                    <div style="width:28px;"></div>
                </div>

                <!-- Body -->
                <div class="flex h-[calc(100%-38px)] px-2 py-2 relative">

                    <!-- Left: Photo + Roll No + Session -->
                    <div class="w-[32%] flex flex-col items-center justify-center border-r border-gray-200 pr-2">

                        <!-- Photo Container -->
                        <div class="relative mb-1 mt-2 flex justify-center">
                            <img src="{{ $photo }}" alt="Photo"
                                 style="width:70px; height:85px; object-fit:cover; border-radius:6px; border:2px solid #4f46e5; background:#fff;">

                            <!-- Session Badge (Black Rounded Rectangle Inline) -->
                            <div style="position:absolute; top:-22px; left:50%; transform:translateX(-50%);
                                        background:#000; color:#fff; font-size:7.5px; font-weight:700;
                                        padding:2px 8px; border-radius:5px; border:1px solid #444;
                                        display:flex; align-items:center; gap:4px; letter-spacing:0.5px;">
                                <span style="opacity:0.8;">Session:</span> <span>{{ $year }}</span>
                            </div>
                        </div>

                        <p class="text-[9px] font-semibold text-gray-700 leading-tight mt-1">
                            Roll No: <span class="text-indigo-700 font-bold">{{ $rollNo }}</span>
                        </p>
                    </div>

                    <!-- Right: Details -->
                    <div class="w-[68%] pl-2 flex flex-col justify-start space-y-[1px] leading-tight text-gray-700">
                        <h2 class="text-[11px] font-bold text-indigo-800 uppercase leading-tight">
                            {{ strtoupper($student->student_name) }}
                        </h2>

                        <p><span class="font-semibold text-gray-700">Course:</span>
                            <span class="font-medium text-gray-800">{{ $course }}</span>
                        </p>

                        <p><span class="font-semibold text-gray-700">Father's Name:</span>
                            <span class="font-medium text-gray-800">{{ $student->father_name }}</span>
                        </p>

                        <p><span class="font-semibold text-gray-700">D.O.B.:</span>
                            <span class="text-gray-800">{{ \Carbon\Carbon::parse($student->dob)->format('d/m/Y') }}</span>
                        </p>

                        <p><span class="font-semibold text-gray-700">Contact:</span>
                            <span class="text-gray-800">{{ $student->contact }}</span>
                        </p>

                        @if(!empty($student->blood_group))
                        <p><span class="font-semibold text-gray-700">Blood Group:</span>
                            <span class="text-red-600 font-bold">{{ $student->blood_group }}</span>
                        </p>
                        @endif

                        <p><span class="font-semibold text-gray-700">Address:</span>
                            <span class="text-gray-800">{{ $student->address }}</span>
                        </p>
                    </div>
                </div>

                <!-- Footer -->
                <div class="absolute bottom-0 left-0 w-full h-6 bg-gradient-to-r from-indigo-600 to-blue-800 text-white text-center flex items-center justify-center text-[8.5px] font-semibold tracking-wide"
                     style="clip-path: polygon(0 0, 100% 30%, 100% 100%, 0% 100%);">
                    📞 Tejas Institute of Technology — Contact: 9598798982
                </div>
            </div>
        @endforeach
    </div>

</body>
</html>
