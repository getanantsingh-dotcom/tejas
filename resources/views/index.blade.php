@extends('layouts.nav')

@section('content')

{{-- ✅ TailwindCSS for this page only --}}
<script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
        corePlugins: { preflight: false },
        theme: {
            extend: {
                colors: {
                    primary: '#06BBCC',
                    secondary: '#182C4A',
                    accent: '#ffc107',
                },
            },
        },
    };
</script>

{{-- ⚠️ IMPORTANT: WOW.js for animation --}}
{{-- Please ensure you include the WOW.js script in your main layout file ('layouts/nav' or similar) for the 'wow fadeInUp' classes to work. --}}
{{-- Example inclusion (usually at the end of the body tag): --}}
{{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/wow/1.1.2/wow.min.js"></script> --}}
{{-- <script>new WOW().init();</script> --}}

@php
    use Illuminate\Support\Facades\Storage;
    use Illuminate\Support\Str;

    if (!function_exists('file_url_or_storage')) {
        function file_url_or_storage($path) {
            if (empty($path)) return null;
            if (\Illuminate\Support\Str::startsWith($path, ['http://','https://'])) return $path;
            $norm = ltrim(str_replace('\\','/',$path), '/');
            return \Illuminate\Support\Facades\Storage::url($norm);
        }
    }

    $popularCourses = \App\Models\Course::query()
        ->when(\Schema::hasColumn('courses','status'), fn($q)=>$q->where('status','active'))
        ->orderByDesc('is_featured')
        ->latest('id')
        ->take(6)
        ->get();
@endphp


{{-- ========= POPULAR COURSES (DYNAMIC) ========= --}}
<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
            <h6 class="section-title bg-white text-center text-primary px-3">Top Courses</h6>
            <h1 class="mb-5">Popular Computer Courses</h1>
        </div>

        <div class="row g-4 justify-content-center">
            @forelse($popularCourses as $course)
                @php
                    $thumb      = file_url_or_storage($course->thumbnail ?? null);
                    $badge      = $course->is_featured ? 'Featured' : ($course->level ?? null);
                    $duration = $course->duration ?: null;
                    $price      = $course->price ?? null;
                    $offer_price = $course->offer_price ?? null;
                    $slug       = $course->slug ?? $course->id;
                @endphp

                <div class="col-xl-4 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <article class="ti-card">
                        <div class="ti-card__media">
                            @if($thumb)
                                <img src="{{ $thumb }}" alt="{{ $course->name }}"
                                     onerror="this.onerror=null;this.src='https://placehold.co/640x420/182C4A/ffffff?text={{ rawurlencode($course->name) }}';">
                            @else
                                <img src="https://placehold.co/640x420/182C4A/ffffff?text={{ rawurlencode($course->name) }}" alt="{{ $course->name }}">
                            @endif

                            @if($badge)
                                <span class="ti-card__ribbon"><i class="fa fa-star me-1"></i>{{ $badge }}</span>
                            @endif

                            {{-- 💰 Price / Offer Price --}}
                            @if($offer_price && $price && $offer_price < $price)
                                <div class="ti-card__pricebox">
                                    <span class="old">₹ {{ number_format($price) }}</span>
                                    <span class="new">₹ {{ number_format($offer_price) }}</span>
                                </div>
                            @elseif($price)
                                <div class="ti-card__pricebox">
                                    <span class="new">₹ {{ number_format($price) }}</span>
                                </div>
                            @endif

                            <div class="ti-card__actions">
                                <a href="{{ route('courses.show', $slug) }}" class="btn btn-sm btn-primary px-3">Read More</a>
                                <a href="{{ route('admission.create') }}" class="btn btn-sm btn-outline-light px-3">Join Now</a>
                            </div>
                        </div>

                        <div class="ti-card__body">
                            <h5 class="ti-card__title">{{ $course->name }}</h5>

                            @if(!empty($course->short_desc))
                                <p class="ti-card__desc">{{ Str::limit($course->short_desc, 115) }}</p>
                            @else
                                <p class="ti-card__desc">Structured syllabus with theory + hands-on practice and assessments.</p>
                            @endif

                            <div class="ti-card__meta">
                                @if($duration)
                                    <span class="ti-chip"><i class="fa fa-clock me-1"></i>{{ $duration }}</span>
                                @endif
                                @if(!empty($course->level))
                                    <span class="ti-chip"><i class="fa fa-layer-group me-1"></i>{{ $course->level }}</span>
                                @endif
                                <span class="ti-chip"><i class="fa fa-graduation-cap me-1"></i>Career-Ready</span>
                            </div>

                            <a href="{{ route('courses.show', $slug) }}" class="btn btn-outline-primary w-100 mt-2 ti-card__cta">
                                Syllabus Details <i class="fa fa-arrow-right ms-2"></i>
                            </a>
                        </div>
                    </article>
                </div>
            @empty
                @for($i=0;$i<3;$i++)
                    <div class="col-lg-4 col-md-6">
                        <article class="ti-card">
                            <div class="ti-card__media">
                                <img src="https://placehold.co/640x420/343a40/ffffff?text=Course+Coming+Soon" alt="Course Coming Soon">
                                <span class="ti-card__ribbon">Upcoming</span>
                            </div>
                            <div class="ti-card__body">
                                <h5 class="ti-card__title">New Course {{ $i+1 }}</h5>
                                <p class="ti-card__desc">We’re crafting an industry-ready curriculum. Stay tuned!</p>
                                <div class="ti-card__meta">
                                    <span class="ti-chip"><i class="fa fa-hourglass-half me-1"></i>Coming Soon</span>
                                </div>
                                <a href="{{ route('inquiry.form') }}" class="btn btn-outline-secondary w-100 mt-2 ti-card__cta">Notify Me</a>
                            </div>
                        </article>
                    </div>
                @endfor
            @endforelse
        </div>
    </div>
</div>

---

{{-- =============================================================== --}}
{{-- ========= 🧡 TESTIMONIALS SECTION (MODERN, ANIMATED, and CIRCULAR IMAGE) ========= --}}
{{-- =============================================================== --}}
@php
    $testimonials = \App\Models\Testimonial::where('status','approved')
        ->with('admission.course')
        ->latest()
        ->take(10)
        ->get();
@endphp

@if($testimonials->count())
<div class="container-xxl py-5 bg-gray-50 wow fadeInUp" data-wow-delay="0.1s">
    <div class="container text-center">
        {{-- Section Title --}}
        <h6 class="section-title bg-white text-center text-primary px-3">What Our Students Say</h6>
        <h1 class="mb-5 text-secondary fw-bold">Success Stories</h1>

        {{-- Testimonial Carousel --}}
        <div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000">
            {{-- Carousel Inner with shadow and white background --}}
            <div class="carousel-inner shadow-lg rounded-3xl bg-white p-5 md:p-10">
                @foreach($testimonials as $key => $t)
                <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                    <div class="d-flex flex-column align-items-center mx-auto max-w-2xl">
                        
                        {{-- 1. Rounded Image (Circular Pic - FIXED for perfect face visibility using object-top) --}}
                        <div class="w-28 h-28 overflow-hidden rounded-full mb-4 shadow-xl border-4 border-primary/50 transition-all duration-300 hover:scale-110">
                            {{-- object-top ensures the image is anchored to the top, preventing the face from being cropped --}}
                            <img class="w-full h-full object-cover **object-top**" 
                                src="{{ $t->admission->photo ? asset('storage/'.$t->admission->photo) : asset('images/default-avatar.png') }}" 
                                alt="{{ $t->admission->student_name ?? 'Student' }} Photo">
                        </div>
                        
                        {{-- 2. Feedback/Quote --}}
                        <p class="text-gray-600 px-2 md:px-4 mb-4 text-lg fst-italic leading-relaxed">
                            <i class="fa fa-quote-left text-primary me-2"></i>
                            {{ $t->feedback }}
                            <i class="fa fa-quote-right text-primary ms-2"></i>
                        </p>
                        
                        {{-- 3. Student Info --}}
                        <h5 class="fw-bolder mb-0 text-secondary">{{ $t->admission->student_name ?? 'Student' }}</h5>
                        <small class="text-primary d-block font-semibold mt-1">{{ $t->admission->course->name ?? 'Program Graduate' }}</small>
                        
                        {{-- 4. Rating Stars --}}
                        <div class="text-accent mt-3 text-xl">
                            @for($i=1; $i<=5; $i++)
                                <i class="fa{{ $i <= $t->rating ? 's' : 'r' }} fa-star transition-colors duration-300"></i>
                            @endfor
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            {{-- Carousel Controls (Modernized) --}}
            <button class="carousel-control-prev" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="prev">
                <span class="bg-primary hover:bg-primary/90 rounded-full p-3 shadow-lg transition-transform duration-300 hover:scale-110" aria-hidden="true">
                    <i class="fa fa-arrow-left text-white text-xl"></i>
                </span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="next">
                <span class="bg-primary hover:bg-primary/90 rounded-full p-3 shadow-lg transition-transform duration-300 hover:scale-110" aria-hidden="true">
                    <i class="fa fa-arrow-right text-white text-xl"></i>
                </span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>
</div>
@endif

---

{{-- ========= Styles ========= --}}
<style>
    .modal-header-gradient {
        background: linear-gradient(90deg, #007bff, #6610f2, #20c997);
        background-size: 200% 200%;
        animation: gradientMove 6s ease infinite alternate;
    }
    @keyframes gradientMove { 
        0% { background-position: 0% 50%; } 
        100% { background-position: 100% 50%; } 
    }

    .ti-card {
        --glow: 0 12px 30px rgba(0,0,0,0.12);
        --glow-hover: 0 18px 50px rgba(6,187,204,0.25);
        background: linear-gradient(180deg,#ffffff,#fbfbff);
        border-radius: 18px;
        box-shadow: var(--glow);
        border: 1px solid rgba(6,187,204,0.08);
        position: relative;
        overflow: hidden;
        transition: transform .28s ease, box-shadow .28s ease;
    }
    .ti-card:hover { transform: translateY(-6px); box-shadow: var(--glow-hover); }
    .ti-card__media { position: relative; height: 230px; overflow: hidden; z-index: 1; }
    .ti-card__media img { width:100%; height:100%; object-fit:cover; transition: transform .5s ease; }
    .ti-card:hover .ti-card__media img { transform: scale(1.05); }
    .ti-card__ribbon {
        position:absolute; top:14px; left:14px;
        background: linear-gradient(135deg,#06BBCC,#6610f2);
        color:#fff; font-size:.78rem; font-weight:700;
        padding:.35rem .6rem; border-radius:999px;
        text-transform:uppercase;
    }
    .ti-card__pricebox {
        position:absolute; top:14px; right:14px;
        background:#fff;
        border:1px solid rgba(6,187,204,0.25);
        border-radius:12px;
        padding:0.35rem 0.6rem;
        display:flex; align-items:center; gap:6px;
        box-shadow:0 8px 24px rgba(0,0,0,0.12);
    }
    .ti-card__pricebox .old { text-decoration:line-through; color:#9ca3af; font-size:0.85rem; font-weight:600; }
    .ti-card__pricebox .new { color:#d93025; font-weight:800; font-size:1rem; }
    .ti-card__actions {
        position:absolute; left:0; right:0; bottom:14px;
        display:flex; justify-content:center; gap:.5rem;
        opacity:0; transform:translateY(8px);
        transition:all .28s ease;
        pointer-events:none;
    }
    .ti-card:hover .ti-card__actions { opacity:1; transform:translateY(0); pointer-events:auto; }
    .ti-card__body { padding:16px; position:relative; z-index:2; }
    .ti-card__title { color:#182C4A; font-weight:800; margin:0 0 .35rem; }
    .ti-card__desc { color:#5b677a; margin:0 0 .75rem; min-height:48px; }
    .ti-card__meta { display:flex; flex-wrap:wrap; gap:.4rem; margin-bottom:.25rem; }
    .ti-chip {
        background:#f3f7fb; border:1px solid rgba(6,187,204,.15);
        color:#415168; padding:.25rem .5rem; border-radius:999px;
        font-size:.78rem; font-weight:600;
    }
    .ti-card__cta { border-radius:12px; }

    /* Custom styles for modern carousel controls - Overrides standard Bootstrap styling */
    #testimonialCarousel .carousel-control-prev,
    #testimonialCarousel .carousel-control-next {
        width: 10%; /* Makes controls less intrusive */
        opacity: 1; /* Always visible */
    }
    #testimonialCarousel .carousel-control-prev-icon,
    #testimonialCarousel .carousel-control-next-icon {
        background-image: none !important; /* Remove default bootstrap icon */
    }
</style>

@endsection