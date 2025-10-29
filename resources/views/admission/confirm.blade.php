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
<style>
    /* Tick animation */
    .tick-container {
        position: relative;
        display: inline-block;
        font-size: 60px;
        animation: popTick 1s ease-out forwards;
    }

    @keyframes popTick {
        0% { transform: scale(0); opacity: 0; }
        50% { transform: scale(1.5); opacity: 1; }
        100% { transform: scale(1); }
    }

    /* Flare sparkle animation */
    .flare {
        position: absolute;
        width: 15px;
        height: 15px;
        background: radial-gradient(circle, #00f6ff, #00796b);
        border-radius: 50%;
        animation: sparkle 1s infinite;
        opacity: 0;
    }

    @keyframes sparkle {
        0% { transform: scale(0); opacity: 0; }
        50% { transform: scale(1.5); opacity: 1; }
        100% { transform: scale(0); opacity: 0; }
    }

    .flare:nth-child(1) { top: -10px; left: -10px; animation-delay: 0s; }
    .flare:nth-child(2) { top: -10px; right: -10px; animation-delay: 0.2s; }
    .flare:nth-child(3) { bottom: -10px; left: -10px; animation-delay: 0.4s; }
    .flare:nth-child(4) { bottom: -10px; right: -10px; animation-delay: 0.6s; }
</style>

<div class="container mt-5 text-center">
    <div class="card shadow-lg p-5">
        {{-- Animated Tick --}}
        <div class="tick-container text-success mb-3 mx-auto">
            ✅
            <span class="flare"></span>
            <span class="flare"></span>
            <span class="flare"></span>
            <span class="flare"></span>
        </div>

        <h3 class="mb-3 text-success">Admission Confirmed</h3>
        <p class="lead">Dear <strong>{{ $admission->student_name }}</strong>, your admission has been successfully submitted.</p>

        {{-- Form Number --}}
        <h4 class="mt-3">Your Form Number</h4>
        <div class="alert alert-info display-6">
            {{ $admission->form_number }}
        </div>

        <p class="mt-2">Please keep this form number safe for future reference.</p>

        {{-- Action Buttons --}}
        <div class="mt-4 d-flex gap-2 justify-content-center flex-wrap">
            <a href="{{ route('admission.download.pdf', $admission->id) }}" class="btn btn-danger">
                Download PDF
            
            <a href="{{ route('admission.create') }}" class="btn btn-secondary">
                New Admission
            </a>
        </div>
    </div>
</div>
</html>