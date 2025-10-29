<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tejas Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Nunito', sans-serif;
            background: linear-gradient(135deg, #1f1c2c, #928dab);
            min-height: 100vh;
        }
        #preloader { position: fixed; left:0; top:0; width:100%; height:100%; background:#111; z-index:9999; display:flex; justify-content:center; align-items:center; }
        .loader { width:80px; height:80px; border:8px solid #f3f3f3; border-top:8px solid #ff0057; border-right:8px solid #00ff99; border-bottom:8px solid #00bfff; border-left:8px solid #fffd00; border-radius:50%; animation: spin 1.5s linear infinite, colorShift 3s linear infinite; }
        @keyframes spin { 0%{transform:rotate(0deg)} 100%{transform:rotate(360deg)} }
        @keyframes colorShift {
            0%{ border-color:#ff0057 #00ff99 #00bfff #fffd00 }
            25%{ border-color:#00ff99 #00bfff #fffd00 #ff0057 }
            50%{ border-color:#00bfff #fffd00 #ff0057 #00ff99 }
            75%{ border-color:#fffd00 #ff0057 #00ff99 #00bfff }
            100%{ border-color:#ff0057 #00ff99 #00bfff #fffd00 }
        }
        .navbar-custom { background:#111; padding:.75rem 1rem; box-shadow:0 4px 15px rgba(0,0,0,.3); }
        .navbar-custom .navbar-brand { font-weight:bold; color:#fff; }
        .navbar-custom .navbar-nav .nav-item .nav-link { color:#fff; font-weight:500; }
        .dashboard-card { background:rgba(255,255,255,.1); backdrop-filter:blur(10px); border-radius:20px; padding:25px; margin:15px 0; text-align:center; color:#fff; box-shadow:0 8px 30px rgba(0,0,0,.5); transition: transform .3s, box-shadow .3s; display:block; text-decoration:none; }
        .dashboard-card:hover { transform: translateY(-10px) rotateX(5deg); box-shadow:0 15px 40px rgba(0,0,0,.6); text-decoration:none; color:#fff; }
        .dashboard-card i { font-size:3rem; margin-bottom:15px; background:linear-gradient(45deg,#ff0057,#00ff99,#00bfff,#fffd00); -webkit-background-clip:text; -webkit-text-fill-color:transparent; animation: iconColorShift 5s linear infinite; }
        @keyframes iconColorShift { 0%{background-position:0% 50%} 50%{background-position:100% 50%} 100%{background-position:0% 50%} }
        .dashboard-card h5 { font-weight:bold; text-transform:uppercase; margin-bottom:0; }
    </style>
</head>
<body>

    <!-- Preloader -->
    <div id="preloader">
        <div class="loader"></div>
    </div>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Tejas Dashboard</a>
            <div class="d-flex ms-auto align-items-center">
                <span class="text-white me-3">
                    <i class="fa fa-user-circle"></i> {{ auth()->user()->name ?? 'Admin' }}
                </span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm">
                        <i class="fa fa-sign-out-alt me-1"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container my-4">
        <!-- header space -->
    </div>

    <!-- Dashboard Cards -->
    <div class="container">
        <div class="row">

            <!-- Admissions (Admin) -->
            <div class="col-lg-3 col-md-6">
                <a href="{{ route('admin.admission.dashboard') }}" class="dashboard-card">
                    <i class="fa fa-user-graduate"></i>
                    <h5>Admissions</h5>
                </a>
            </div>

            <!-- Inquiries (Admin) -->
            <div class="col-lg-3 col-md-6">
                <a href="{{ route('admin.inquiries.index') }}" class="dashboard-card">
                    <i class="fa fa-globe"></i>
                    <h5>Inquiries</h5>
                </a>
            </div>

            <!-- Courses (Admin Resource) -->
            <div class="col-lg-3 col-md-6">
                <a href="{{ route('admin.courses.index') }}" class="dashboard-card">
                    <i class="fa fa-book"></i>
                    <h5>Manage Courses</h5>
                </a>
            </div>

            <!-- Books (Admin) -->
            <div class="col-lg-3 col-md-6">
                <a href="{{ route('admin.books.index') }}" class="dashboard-card">
                    <i class="fa fa-book-open"></i>
                    <h5>Books</h5>
                </a>
            </div>

            <!-- Fees (Admin) -->
            <div class="col-lg-3 col-md-6">
                <a href="{{ route('admin.fees.index') }}" class="dashboard-card">
                    <i class="fa fa-file-invoice"></i>
                    <h5>Fee Slip</h5>
                </a>
            </div>

            <!-- ID Cards (Admin) -->
            <div class="col-lg-3 col-md-6">
                <a href="{{ route('admin.idcards.index') }}" class="dashboard-card">
                    <i class="fa fa-id-card"></i>
                    <h5>Identity Card</h5>
                </a>
            </div>

            <!-- MCQ (Admin) -->
            <div class="col-lg-3 col-md-6">
                <a href="{{ route('admin.mcq.index') }}" class="dashboard-card">
                    <i class="fa fa-pencil-alt"></i>
                    <h5>MCQ</h5>
                </a>
            </div>

            <!-- Study Materials (Admin) -->
            <div class="col-lg-3 col-md-6">
                <a href="{{ route('admin.subjects.index') }}" class="dashboard-card">
                    <i class="fas fa-chalkboard-teacher"></i>
                    <h5>Study Materials</h5>
                </a>
            </div>

             <!-- testimonials (Admin) -->
            <div class="col-lg-3 col-md-6">
                <a href="{{ route('admin.testimonials.index') }}" class="dashboard-card">
                    <i class="fas fa-chalkboard-teacher"></i>
                    <h5>Testimonials</h5>
                </a>
            </div>

        </div>
    </div>

    <!-- JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(window).on('load', function () { $('#preloader').fadeOut('slow'); });
    </script>
</body>
</html>
