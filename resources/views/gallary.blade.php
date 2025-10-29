@extends('layouts.nav')

@section('content')
    <!-- Header Section -->
    <div class="container-fluid bg-primary py-5 mb-5 page-header">
        <div class="container py-5 text-center">
            <h1 class="display-3 text-white animated slideInDown">Our Gallery</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center">
                    <li class="breadcrumb-item"><a class="text-white" href="{{ url('/') }}">Home</a></li>
                    <li class="breadcrumb-item text-white active" aria-current="page">Gallery</li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Gallery Section -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center wow fadeInUp mb-5" data-wow-delay="0.1s">
                <h6 class="section-title bg-white text-center text-primary px-3">Gallery</h6>
                <h1 class="mb-5">Memorable Moments of TEJAS</h1>
            </div>

            <div class="row g-4">
                @foreach([
                    'img/gallery1.jpg',
                    'img/gallery2.jpg',
                    'img/gallery3.jpg',
                    'img/gallery4.jpg',
                    'img/gallery5.jpg',
                    'img/gallery6.jpg',
                    'img/gallery7.jpg',
                    'img/gallery8.jpg',
                    'img/gallery9.jpg'
                ] as $img)
                    <div class="col-lg-4 col-md-6 col-sm-12 wow zoomIn" data-wow-delay="0.1s">
                        <div class="gallery-item position-relative overflow-hidden rounded">
                            <img src="{{ asset($img) }}" alt="Gallery Image" class="img-fluid" style="height: 250px; object-fit: cover;">
                            <div class="gallery-overlay position-absolute top-0 start-0 w-100 h-100 bg-dark bg-opacity-50 d-flex align-items-center justify-content-center text-white fw-bold fs-5 opacity-0 hover-opacity-100 transition">
                                Tejas Institute
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Small CSS for hover effect -->
    <style>
        .gallery-item { transition: transform 0.3s ease-in-out; }
        .gallery-item:hover { transform: scale(1.05); }
        .gallery-overlay { opacity: 0; transition: opacity 0.3s ease-in-out; }
        .gallery-item:hover .gallery-overlay { opacity: 1; }
    </style>
@endsection
