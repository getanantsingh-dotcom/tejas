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
<div class="container py-4">
    <div class="card shadow-lg border-0 rounded-4" style="background: linear-gradient(135deg, #e0f7fa, #fffde7);">
        <div class="card-body p-4">
            <h2 class="text-center mb-4 fw-bold text-primary">Admission Form</h2>

            {{-- Success/Error Messages --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Admission Form --}}
            <form id="admissionForm" action="{{ route('admission.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- Course --}}
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="course_id" class="fw-bold">Selected Course</label>
                        <select name="course_id" id="course_id" class="form-control" required>
                            <option value="">-- Select Course --</option>
                            @foreach($courses as $course)
                                <option value="{{ $course->id }}">{{ $course->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="fw-bold">Course Duration</label>
                        <input type="text" id="course_duration" name="course_duration" class="form-control" readonly>
                    </div>
                </div>

                {{-- Student Info --}}
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="fw-bold">Student Name</label>
                        <input type="text" name="student_name" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="fw-bold">Father Name</label>
                        <input type="text" name="father_name" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="fw-bold">Mother Name</label>
                        <input type="text" name="mother_name" class="form-control">
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="fw-bold">Date of Birth</label>
                        <input type="text" id="dob" name="dob" class="form-control" placeholder="Select Date" required>
                    </div>
                    <div class="col-md-4">
                        <label class="fw-bold">Gender</label>
                        <select name="gender" class="form-control" required>
                            <option value="">-- Select Gender --</option>
                            <option>Male</option>
                            <option>Female</option>
                            <option>Other</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="fw-bold">Contact Number</label>
                        <input type="text" name="contact" class="form-control" required>
                    </div>
                </div>

                {{-- IDs --}}
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="fw-bold">Aadhar Number</label>
                        <input type="text" name="aadhar_no" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="fw-bold">Apaar ID</label>
                        <input type="text" name="apaar_id" class="form-control">
                    </div>
                </div>

                {{-- Email ID --}}
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="fw-bold">Email:</label>
                        <input type="email" name="email" id="email1" class="form-control" required value="{{ old('email') }}">
                    </div>  
                    <div class="col-md-6">
                        <label class="fw-bold">Confirm Email:</label>
                        <input type="email" name="email_confirmation" id="email2" class="form-control" required value="{{ old('email_confirmation') }}">
                        <span id="emailFeedback" style="font-weight:bold; display:block; margin-top:5px;"></span>
                    </div>        
                </div>

                {{-- Education --}}
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="fw-bold">Qualification</label>
                        <input type="text" name="qualification" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="fw-bold">Passing Year</label>
                        <input type="text" pattern="\d{4}" maxlength="4" name="passing_year" class="form-control">
                    </div>
                </div>

                {{-- Address --}}
                <div class="mb-3">
                    <label class="fw-bold">Full Address</label>
                    <textarea name="address" class="form-control" required></textarea>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="fw-bold">Locality</label>
                        <input type="text" name="locality" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="fw-bold">State</label>
                        <select name="state" class="form-control" required>
                            <option value="">-- Select State --</option>
                            @foreach($states as $state)
                                <option value="{{ $state }}">{{ $state }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="fw-bold">District</label>
                        <input type="text" name="district" class="form-control">
                    </div>
                </div>

                <div class="mb-3" style="max-width: 200px;">
                    <label class="fw-bold">Pin Code</label>
                    <input type="text" name="pincode" class="form-control" required>
                </div>

                {{-- Uploads Preview Box --}}
                <div class="mb-3">
                    <label class="fw-bold">Upload Documents</label>
                    <div class="d-flex gap-3 p-3 border rounded bg-light justify-content-around">
                        <div class="text-center">
                            <label for="photo"><b>Photo:</b></label>
                            <input type="file" name="photo" id="photoInput" class="form-control mb-2">
                            <img id="photoPreview" src="" alt="Photo" class="img-thumbnail d-none" width="100">
                        </div>
                        <div class="text-center">
                            <label for="signature"><b>Signature:</b></label>
                            <input type="file" name="signature" id="signatureInput" class="form-control mb-2">
                            <img id="signaturePreview" src="" alt="Signature" class="img-thumbnail d-none" width="100">
                        </div>
                        <div class="text-center">
                            <label for="thumb"><b>Thumb:</b></label>
                            <input type="file" name="thumb" id="thumbInput" class="form-control mb-2">
                            <img id="thumbPreview" src="" alt="Thumb" class="img-thumbnail d-none" width="100">
                        </div>
                    </div>
                </div>

                {{-- Terms --}}
                <div class="form-group mb-3">
                    <label>
                        <input type="checkbox" name="terms_accepted" required>
                        <span id="termsText">
                            I, <span id="candidateName"></span>, S/o / D/o <span id="fatherName"></span>, hereby declare that all the information provided by me is true and correct to the best of my knowledge, and I shall be solely responsible for any discrepancy found.
                        </span>
                    </label>
                </div>

                {{-- Buttons --}}
                <div class="d-flex justify-content-center gap-3">
                    <button type="submit" class="btn btn-success px-4">Submit</button>
                    <button type="reset" class="btn btn-secondary px-4">Reset</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Scripts --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
    document.getElementById("admissionForm").addEventListener("submit", function (e) {
    // Email match check
    const email1 = document.getElementById('email1');
    const email2 = document.getElementById('email2');
    if (email1.value !== email2.value) {
        e.preventDefault();
        alert("Emails do not match! Please correct them.");
        email1.focus();
        return false;
    }
    // Loader only
    const loader = document.createElement("div");
    loader.innerHTML = `<div style="position:fixed;top:0;left:0;width:100%;height:100%;background:#ffffffcc;display:flex;align-items:center;justify-content:center;z-index:9999;">
        <div class="spinner-border text-primary" style="width: 4rem; height: 4rem;" role="status"></div>
    </div>`;
    document.body.appendChild(loader);
    // Don't preventDefault here
});

</script>

<script>
    // Attractive Calendar
    flatpickr("#dob", {
        altInput: true,
        altFormat: "d-m-Y",
        dateFormat: "Y-m-d",
        maxDate: "today"
    });

    // Auto-fill Course Duration
    const courses = @json($courses);
    const selectCourse = document.getElementById("course_id");
    const courseDuration = document.getElementById("course_duration");

    selectCourse.addEventListener("change", function () {
        const selected = courses.find(c => c.id == this.value);
        courseDuration.value = selected ? selected.duration : "";
    });

    // Auto-fill terms
    document.querySelector('input[name="student_name"]').addEventListener("input", function () {
        document.getElementById("candidateName").textContent = this.value;
    });
    document.querySelector('input[name="father_name"]').addEventListener("input", function () {
        document.getElementById("fatherName").textContent = this.value;
    });

    // Image Previews
    function previewImage(input, previewId) {
        const file = input.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = e => {
                const img = document.getElementById(previewId);
                img.src = e.target.result;
                img.classList.remove("d-none");
            };
            reader.readAsDataURL(file);
        }
    }

    document.getElementById("photoInput").addEventListener("change", function () {
        previewImage(this, "photoPreview");
    });
    document.getElementById("signatureInput").addEventListener("change", function () {
        previewImage(this, "signaturePreview");
    });
    document.getElementById("thumbInput").addEventListener("change", function () {
        previewImage(this, "thumbPreview");
    });

    // Confirm & Preloader
    document.getElementById("admissionForm").addEventListener("submit", function (e) {
        e.preventDefault();
        if (confirm("Are you sure you want to submit this form?")) {
            const loader = document.createElement("div");
            loader.innerHTML = `
                <div style="position:fixed;top:0;left:0;width:100%;height:100%;background:#ffffffcc;display:flex;align-items:center;justify-content:center;z-index:9999;">
                    <div class="spinner-border text-primary" style="width: 4rem; height: 4rem;" role="status"></div>
                </div>`;
            document.body.appendChild(loader);
            this.submit();
        }
    });
</script>

</html>
