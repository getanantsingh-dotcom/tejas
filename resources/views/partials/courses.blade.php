@php
    use Illuminate\Support\Str;
    use Illuminate\Support\Facades\Storage;

    if (!function_exists('file_url_or_storage')) {
        function file_url_or_storage($path) {
            if (empty($path)) return null;
            if (\Illuminate\Support\Str::startsWith($path, ['http://','https://'])) return $path;
            $norm = ltrim(str_replace('\\','/',$path), '/');
            return \Illuminate\Support\Facades\Storage::url($norm);
        }
    }
@endphp

<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
            <h6 class="section-title bg-white text-center text-primary px-3">Courses</h6>
            <h1 class="mb-5">Popular Courses</h1>
        </div>

        <div class="row g-4 justify-content-center">
            @forelse($courses as $course)
                @php
                    // wow delay rotate: 0.1s, 0.3s, 0.5s
                    $delays = ['0.1s','0.3s','0.5s'];
                    $delay  = $delays[$loop->index % 3];

                    // image priority: thumbnail -> image -> fallback asset (cycle 1..3)
                    $thumb = file_url_or_storage($course->thumbnail ?? $course->image ?? null);
                    $fallbackIdx = ($loop->index % 3) + 1;
                    $fallbackImg = asset("img/course-{$fallbackIdx}.jpg");

                    // safe fields + fallbacks
                    $price    = $course->price ?? null;
                    $duration = $course->duration ?? 'Six Months';
                    $daily    = $course->daily_hours ?? $course->time_per_day ?? '2:00 Hrs/Day';
                    $students = $course->students_count ?? $course->enrolled_count ?? null;
                    $stars    = 5;
                    $reviews  = $course->reviews_count ?? 123;
                    $slug     = $course->slug ?? $course->id; // fallback
                @endphp

                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="{{ $delay }}">
                    <div class="course-item bg-light">
                        <div class="position-relative overflow-hidden">
                            <img class="img-fluid"
                                 src="{{ $thumb ?? $fallbackImg }}"
                                 alt="{{ $course->name }}"
                                 onerror="this.onerror=null;this.src='{{ $fallbackImg }}';">

                            <div class="w-100 d-flex justify-content-center position-absolute bottom-0 start-0 mb-4">
                                <a href="{{ route('courses.show', $slug) }}"
                                   class="flex-shrink-0 btn btn-sm btn-primary px-3 border-end"
                                   style="border-radius: 30px 0 0 30px;">Read More</a>
                                <a href="{{ route('admission.create') }}"
                                   class="flex-shrink-0 btn btn-sm btn-primary px-3"
                                   style="border-radius: 0 30px 30px 0;">Join Now</a>
                            </div>
                        </div>

                        <div class="text-center p-4 pb-0">
                            @if($price)
                                <h3 class="mb-0">Rs. {{ is_numeric($price) ? number_format($price) : $price }}</h3>
                            @else
                                <h3 class="mb-0">Contact for Fee</h3>
                            @endif

                            <div class="mb-3">
                                @for($i=0;$i<$stars;$i++)
                                    <small class="fa fa-star text-primary"></small>
                                @endfor
                                <small>({{ $reviews }})</small>
                            </div>

                            <h5 class="mb-4">
                                {{ $course->name }}
                            </h5>
                        </div>

                        <div class="d-flex border-top">
                            <small class="flex-fill text-center border-end py-2">
                                <i class="fa fa-user-tie text-primary me-2"></i>{{ $duration }}
                            </small>
                            <small class="flex-fill text-center border-end py-2">
                                <i class="fa fa-clock text-primary me-2"></i>{{ $daily }}
                            </small>
                            <small class="flex-fill text-center py-2">
                                <i class="fa fa-user text-primary me-2"></i>
                                {{ $students ? $students.' Students' : 'New Batch' }}
                            </small>
                        </div>
                    </div>
                </div>
            @empty
                {{-- No courses fallback (3 placeholders to keep layout) --}}
                @for($i=1;$i<=3;$i++)
                    <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="{{ ['0.1s','0.3s','0.5s'][($i-1)%3] }}">
                        <div class="course-item bg-light">
                            <div class="position-relative overflow-hidden">
                                <img class="img-fluid" src="{{ asset("img/course-$i.jpg") }}" alt="Course">
                                <div class="w-100 d-flex justify-content-center position-absolute bottom-0 start-0 mb-4">
                                    <a href="#" class="flex-shrink-0 btn btn-sm btn-primary px-3 border-end"
                                       style="border-radius: 30px 0 0 30px;">Read More</a>
                                    <a href="{{ route('admission.create') }}" class="flex-shrink-0 btn btn-sm btn-primary px-3"
                                       style="border-radius: 0 30px 30px 0;">Join Now</a>
                                </div>
                            </div>
                            <div class="text-center p-4 pb-0">
                                <h3 class="mb-0">Rs. 0</h3>
                                <div class="mb-3">
                                    <small class="fa fa-star text-primary"></small>
                                    <small class="fa fa-star text-primary"></small>
                                    <small class="fa fa-star text-primary"></small>
                                    <small class="fa fa-star text-primary"></small>
                                    <small class="fa fa-star text-primary"></small>
                                    <small>(0)</small>
                                </div>
                                <h5 class="mb-4">Course Coming Soon</h5>
                            </div>
                            <div class="d-flex border-top">
                                <small class="flex-fill text-center border-end py-2">
                                    <i class="fa fa-user-tie text-primary me-2"></i>— 
                                </small>
                                <small class="flex-fill text-center border-end py-2">
                                    <i class="fa fa-clock text-primary me-2"></i>—
                                </small>
                                <small class="flex-fill text-center py-2">
                                    <i class="fa fa-user text-primary me-2"></i>—
                                </small>
                            </div>
                        </div>
                    </div>
                @endfor
            @endforelse
        </div>

        {{-- Pagination (auto if $courses is LengthAwarePaginator) --}}
        @if(method_exists($courses, 'links'))
            <div class="mt-4 d-flex justify-content-center">
                {!! $courses->links() !!}
            </div>
        @endif
    </div>
</div>
