@extends('layouts.nav')

@section('content')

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
      ->take(90)
      ->get();
@endphp

<div class="container-xxl py-5">
  <div class="container">
    <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
      <h6 class="section-title bg-white text-center text-primary px-3">Top Courses</h6>
      <h1 class="mb-5">Popular Computer Courses</h1>
    </div>

    <div class="row g-4 justify-content-center">
      @forelse($popularCourses as $course)
        @php
          $thumb    = file_url_or_storage($course->thumbnail ?? null);
          $badge    = $course->is_featured ? 'Featured' : ($course->level ?? null);
          $duration = $course->duration ?: null;
          $price    = $course->price ?? null;
          $offer_price = $course->offer_price ?? null;
          $slug     = $course->slug ?? $course->id;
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
                <span class="ti-card__ribbon">
                  <i class="fa fa-star me-1"></i>{{ $badge }}
                </span>
              @endif

              {{-- ✅ Offer Price Display --}}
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
                <a href="{{ route('inquiry.form') }}" class="btn btn-outline-secondary w-100 mt-2 ti-card__cta">
                  Notify Me
                </a>
              </div>
            </article>
          </div>
        @endfor
      @endforelse
    </div>
  </div>
</div>

{{-- ========= Styles ========= --}}
<style>
  /* ---------- Tejas: Premium Course Card ---------- */
  .ti-card{
    --ring: rgba(6,187,204,0.35);
    --glow: 0 12px 30px rgba(0,0,0,0.12);
    --glow-hover: 0 18px 50px rgba(6,187,204,0.25);
    background: linear-gradient(180deg,#ffffff, #fbfbff);
    border-radius: 18px;
    box-shadow: var(--glow);
    overflow: hidden;
    border: 1px solid rgba(6,187,204,0.08);
    position: relative;
    transition: transform .28s ease, box-shadow .28s ease, border-color .28s ease;
  }
  .ti-card:hover{ transform: translateY(-6px); box-shadow: var(--glow-hover); border-color: rgba(6,187,204,0.25); }

  .ti-card__media{ position:relative; height:230px; overflow:hidden; }
  .ti-card__media img{ width:100%; height:100%; object-fit:cover; transition: transform .5s ease; }
  .ti-card:hover .ti-card__media img{ transform: scale(1.05); }

  .ti-card__ribbon{
    position:absolute; top:14px; left:14px;
    background: linear-gradient(135deg,#06BBCC,#6610f2);
    color:#fff; font-size:.78rem; font-weight:700;
    padding:.35rem .6rem; border-radius:999px; box-shadow:0 6px 20px rgba(0,0,0,.18);
    text-transform:uppercase;
  }

  /* ✅ New Price Styling */
  .ti-card__pricebox{
    position:absolute;
    top:14px; right:14px;
    background:#fff;
    border:1px solid rgba(6,187,204,0.25);
    border-radius:12px;
    padding:0.35rem 0.6rem;
    display:flex;
    align-items:center;
    gap:6px;
    box-shadow:0 8px 24px rgba(0,0,0,0.12);
  }
  .ti-card__pricebox .old{
    text-decoration:line-through;
    color:#9ca3af;
    font-size:.85rem;
    font-weight:600;
  }
  .ti-card__pricebox .new{
    color:#d93025;
    font-weight:800;
    font-size:1rem;
  }

  .ti-card__actions{
    position:absolute; left:0; right:0; bottom:14px;
    display:flex; justify-content:center; gap:.5rem; opacity:0; transform:translateY(8px);
    transition:all .28s ease;
  }
  .ti-card:hover .ti-card__actions{ opacity:1; transform:translateY(0); }

  .ti-card__body{ padding:16px; }
  .ti-card__title{ color:#182C4A; font-weight:800; margin-bottom:.35rem; }
  .ti-card__desc{ color:#5b677a; margin-bottom:.75rem; min-height:48px; }
  .ti-card__meta{ display:flex; flex-wrap:wrap; gap:.4rem; margin-bottom:.25rem; }
  .ti-chip{
    background:#f3f7fb;
    border:1px solid rgba(6,187,204,.15);
    color:#415168;
    padding:.25rem .5rem;
    border-radius:999px;
    font-size:.78rem;
    font-weight:600;
  }
  .ti-card__cta{ border-radius:12px; }
</style>

@endsection
