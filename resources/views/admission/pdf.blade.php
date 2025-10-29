<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Final</title>
    <style>
        body { 
            font-family: DejaVu Sans, sans-serif; 
            font-size: 14px; 
            position: relative;
        }

        /* Watermark */
        body::before {
            content: "TEJAS";
            position: fixed;
            top: 45%;
            left: 25%;
            font-size: 60px;
            color: rgba(200,200,200,0.2);
            transform: rotate(-30deg);
            z-index: 0;
        }

        .header { 
            text-align: center; 
            margin-bottom: 20px; 
            z-index: 1;
            position: relative;
        }

        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 10px; 
            z-index: 1;
            position: relative;
        }

        table, th, td { 
            border: 1px solid #000; 
            padding: 8px; 
        }

        th { 
            background-color: #00796b; 
            color: white; 
            text-align: left; 
        }

        td { 
            vertical-align: top; 
        }

        .image-box {
            width: 100px;
            height: 100px;
            border: 2px solid #000;
            border-radius: 8px;
            overflow: hidden;
        }

        .image-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

    </style>
</head>
<body>
    <div class="header">
        <h2>TEJAS INSTITUTE OF TECHNOLOGY</h2>
        <p>CHHITEPATTI AND SIKIYA BRANCH DOSTPUR ROAD SULTANPUR UP. 228131</p>
        <h3>Admission Form</h3>
        <p><strong>Form No:</strong> {{ $formNumber }}</p>
    </div>

    {{-- Images row --}}
    <table>
        <tr>
            <th>Photo</th>
            <th>Signature</th>
            <th>Thumb</th>
        </tr>
        <tr>
            <td>
                @if($admission->photo)
                    <div class="image-box">
                        <img src="{{ public_path('storage/'.$admission->photo) }}" alt="Photo">
                    </div>
                @endif
            </td>
            <td>
                @if($admission->signature)
                    <div class="image-box">
                        <img src="{{ public_path('storage/'.$admission->signature) }}" alt="Signature">
                    </div>
                @endif
            </td>
            <td>
                @if($admission->thumb)
                    <div class="image-box">
                        <img src="{{ public_path('storage/'.$admission->thumb) }}" alt="Thumb">
                    </div>
                @endif
            </td>
        </tr>
    </table>

    {{-- Main Data Table --}}
    <table>
        {{-- Admission Date & Time Row --}}
        <tr>
            <th>Admission Date & Time</th>
            <td colspan="2">{{ \Carbon\Carbon::parse($admission->created_at)->format('d-m-Y H:i') }}</td>
        </tr>

        <tr>
            <th>Course</th>
            <td colspan="2">{{ $admission->course->name }}</td>
        </tr>
        <tr>
            <th>Duration</th>
            <td colspan="2">{{ $admission->course_duration }}</td>
        </tr>
        <tr>
            <th>Name</th>
            <td colspan="2">{{ $admission->student_name }}</td>
        </tr>
        <tr>
            <th>Father's Name</th>
            <td colspan="2">{{ $admission->father_name }}</td>
        </tr>
        <tr>
            <th>Mother's Name</th>
            <td colspan="2">{{ $admission->mother_name }}</td>
        </tr>
        <tr>
            <th>Date of Birth</th>
            <td colspan="2">{{ $admission->dob }}</td>
        </tr>
        <tr>
            <th>Gender</th>
            <td colspan="2">{{ $admission->gender }}</td>
        </tr>
        <tr>
            <th>Contact</th>
            <td colspan="2">{{ $admission->contact }}</td>
        </tr>
        <tr>
            <th>Aadhar No</th>
            <td colspan="2">{{ $admission->aadhar_no }}</td>
        </tr>
        <tr>
            <th>Apaar ID</th>
            <td colspan="2">{{ $admission->apaar_id }}</td>
        </tr>
        <tr>
            <th>Email</th>
            <td colspan="2">{{ $admission->email }}</td>
        </tr>
        <tr>
            <th>Qualification</th>
            <td colspan="2">{{ $admission->qualification }} ({{ $admission->passing_year }})</td>
        </tr>
        <tr>
            <th>Address</th>
            <td colspan="2">
                {{ $admission->address }}, {{ $admission->locality }}<br>
                {{ $admission->district }}, {{ $admission->state }} - {{ $admission->pincode }}
            </td>
        </tr>
    </table>
</body>
</html>
