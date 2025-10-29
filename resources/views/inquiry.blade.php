@extends('layouts.nav')

@section('content')


    <!-- Spinner Start -->
    <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>
    <!-- Spinner End -->


   

    <!-- Form start -->
    <div class="container mt-5">
        <div class="row justify-content-center text-center wow fadeInUp" data-wow-delay="0.1s">
            <div class="col-md-8">

                <div class="card shadow-lg rounded-4">
                    <div class="card-header bg-primary text-white text-center rounded-top-4">
                        <h3 class="mb-0" style="color:red;">Student Inquiry Form</h3>
                    </div>

                    <div class="card-body p-4">
                        @if(session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif

                        <form action="{{ route('inquiry.store') }}" method="POST">
                            @csrf

                            <!-- Course Name -->
                            <div class="mb-3 text-start fw-bold">
                                <label class="form-label">Course Name:</label>
                                <select name="course_id" class="form-select" required>
                                    <option value="">Select Course</option>
                                    @foreach($courses as $course)
                                        <option value="{{ $course->id }}">{{ $course->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Student Name -->
                            <div class="mb-3 text-start fw-bold">
                                <label class="form-label">Student Name:</label>
                                <input type="text" name="student_name" class="form-control" placeholder="Enter student name" required>
                            </div>

                            <!-- Father Name -->
                            <div class="mb-3 text-start fw-bold">
                                <label class="form-label">Father Name:</label>
                                <input type="text" name="father_name" class="form-control" placeholder="Enter father name" required>
                            </div>

                            <!-- Contact -->
                            <div class="mb-3 text-start fw-bold">
                                <label class="form-label">Contact:</label>
                                <input type="tel" name="contact" class="form-control" placeholder="Enter contact number" required>
                            </div>

                            <!-- Gender -->
                            <div class="mb-3 text-start fw-bold">
                                <label class="form-label">Gender:</label>
                                <select name="gender" class="form-select" required>
                                    <option value="">Select Gender</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>

                            <!-- Qualification -->
                            <div class="mb-3 text-start fw-bold">
                                <label class="form-label">Qualification:</label>
                                <input type="text" name="qualification" class="form-control" placeholder="Enter qualification" required>
                            </div>

                            <!-- Address -->
                            <div class="mb-3 text-start fw-bold">
                                <label class="form-label">Address:</label>
                                <textarea name="address" class="form-control" rows="3" placeholder="Enter address" required></textarea>
                            </div>

                            <!-- Submit Button -->
                            <div class="text-center">
                                <button type="submit" class="btn btn-primary px-4">Submit Inquiry</button>
                            </div>

                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- Form End -->

    <!-- Footer Start -->
    <div class="container-fluid bg-dark text-light footer pt-5 mt-5 wow fadeIn" data-wow-delay="0.1s">
        <!-- Footer content same as before -->
    </div>
    <!-- Footer End -->

    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>


@endsection