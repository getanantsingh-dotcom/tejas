<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Tejas Computer Courses</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="{{ asset('img/favicon.ico') }}" rel="icon">

<!-- Google Web Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Nunito:wght@600;700;800&display=swap" rel="stylesheet">

<!-- Icon Font Stylesheet -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

<!-- Libraries Stylesheet -->
<link href="{{ asset('lib/animate/animate.min.css') }}" rel="stylesheet">
<link href="{{ asset('lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">

<!-- Customized Bootstrap Stylesheet -->
<link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">

<!-- Template Stylesheet -->
<link href="{{ asset('css/style.css') }}" rel="stylesheet">

</head>
@section('content')
<div class="container mt-4">
    <h3 class="text-center mb-4">Student Preview</h3>

    <div class="card shadow-lg p-4">
        <table class="table table-bordered">
            <tr>
                <th>Form No</th>
                <td>{{ $admission->form_number ?? 'Not Generated' }}</td>
            </tr>
            <tr>
                <th>Course</th>
                <td>{{ $admission->course->name }} ({{ $admission->course_duration }})</td>
            </tr>
            <tr>
                <th>Name</th>
                <td>{{ $admission->student_name }}</td>
            </tr>
            <tr>
                <th>Father's Name</th>
                <td>{{ $admission->father_name }}</td>
            </tr>
            <tr>
                <th>Mother's Name</th>
                <td>{{ $admission->mother_name }}</td>
            </tr>
            <tr>
                <th>Date of Birth</th>
                <td>{{ \Carbon\Carbon::parse($admission->dob)->format('d-m-Y') }}</td>
            </tr>
            <tr>
                <th>Gender</th>
                <td>{{ $admission->gender }}</td>
            </tr>
            <tr>
                <th>Contact</th>
                <td>{{ $admission->contact }}</td>
            </tr>
            <tr>
                <th>Aadhar No</th>
                <td>{{ $admission->aadhar_no }}</td>
            </tr>
            <tr>
                <th>Apaar ID</th>
                <td>{{ $admission->apaar_id }}</td>
            </tr>
            <tr>
                <th>Email</th>
                <td>{{ $admission-> email}}</td>
            </tr>
            <tr>
                <th>Qualification</th>
                <td>{{ $admission->qualification }} ({{ $admission->passing_year }})</td>
            </tr>
            <tr>
                <th>Address</th>
                <td>
                    {{ $admission->address }},
                    {{ $admission->locality }},
                    {{ $admission->district }},
                    {{ $admission->state }} - {{ $admission->pincode }}
                </td>
            </tr>
        </table>

        {{-- Uploaded Files --}}
        <div class="row my-3">
            @if($admission->photo)
                <div class="col-md-4 text-center">
                    <p><strong>Photo</strong></p>
                    <img src="{{ asset('storage/'.$admission->photo) }}" class="img-thumbnail" style="max-width:150px;">
                </div>
            @endif
            @if($admission->signature)
                <div class="col-md-4 text-center">
                    <p><strong>Signature</strong></p>
                    <img src="{{ asset('storage/'.$admission->signature) }}" class="img-thumbnail" style="max-width:150px;">
                </div>
            @endif
            @if($admission->thumb)
                <div class="col-md-4 text-center">
                    <p><strong>Thumb</strong></p>
                    <img src="{{ asset('storage/'.$admission->thumb) }}" class="img-thumbnail" style="max-width:150px;">
                </div>
            @endif
        </div>

        {{-- Action Buttons --}}
        <div class="d-flex gap-2 justify-content-center mt-4">
            <form action="{{ route('admission.confirm', $admission->id) }}" method="GET">
                @csrf
                <button type="submit" class="btn btn-success">Confirm & Submit</button>
            </form>

            

            
        </div>
    </div>
</div>
</html>
