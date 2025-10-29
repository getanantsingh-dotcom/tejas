<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Str;

// Related models (explicit imports keep things clear)
use App\Models\Subject;
use App\Models\Chapter;
use App\Models\Topic;
use App\Models\StudyMaterial;
use App\Models\CourseFaq;
use App\Models\Batch;
use App\Models\Instructor;
use App\Models\Enrollment;

class Course extends Model
{
    protected $table = 'courses';

    /**
     * Mass assignment
     * - Guard nothing so admin forms can save all fields you added via migrations
     *   (slug, descriptions, pricing, flags, media, SEO…)
     * - If you want to be stricter, replace with a $fillable list.
     */
    protected $guarded = [];

    /**
     * Casts for consistent types in code & JSON.
     */
    protected $casts = [
        'emi_available'  => 'boolean',
        'is_featured'    => 'boolean',
        'price'          => 'decimal:2',
        'offer_price'    => 'decimal:2',
        'rating_avg'     => 'decimal:2',   // if present
        'rating_count'   => 'integer',     // if present
        'students_count' => 'integer',     // if present
    ];

    /**
     * Route model binding via slug (public landing: /courses/{course})
     */
    public function getRouteKeyName()
    {
        return 'slug';
    }

    /**
     * Auto-generate unique slug on create if empty.
     */
    protected static function booted(): void
    {
        static::creating(function (Course $course) {
            if (empty($course->slug) && !empty($course->name)) {
                $base = Str::slug($course->name) ?: 'course';
                $slug = $base;
                $i = 2;
                while (static::where('slug', $slug)->exists()) {
                    $slug = "{$base}-{$i}";
                    $i++;
                }
                $course->slug = $slug;
            }
        });
    }

    /**
     * Computed: final_price = offer_price ?? price
     */
    protected function finalPrice(): Attribute
    {
        return Attribute::get(function () {
            return $this->offer_price ?? $this->price;
        });
    }

    /* ========================= Scopes ========================= */

    public function scopeActive($q)
    {
        return $q->where('status', 'active');
    }

    public function scopeFeatured($q)
    {
        return $q->where('is_featured', true);
    }

    public function scopeSearch($q, ?string $term)
    {
        $term = trim((string) $term);
        if ($term === '') return $q;
        return $q->where(function ($w) use ($term) {
            $w->where('name', 'like', "%{$term}%")
              ->orWhere('slug', 'like', "%{$term}%");
        });
    }

    /* ====================== Relationships ====================== */

    // Subjects (ordered)
    public function subjects()
    {
        return $this->hasMany(Subject::class)->orderBy('position');
    }

    // Chapters via Subjects (ordered)
    public function chapters()
    {
        return $this->hasManyThrough(
            Chapter::class, Subject::class,
            'course_id',   // Foreign key on subjects
            'subject_id'   // Foreign key on chapters
        )->orderBy('position');
    }

    // Topics via Chapters (ordered)
    public function topics()
    {
        return $this->hasManyThrough(
            Topic::class, Chapter::class,
            'subject_id',  // FK on chapters → subjects.id
            'chapter_id'   // FK on topics   → chapters.id
        )->orderBy('position');
    }

    // All study materials linked directly (you also backfilled course_id)
    public function studyMaterials()
    {
        return $this->hasMany(StudyMaterial::class, 'course_id');
    }

    // Preview materials for landing (needs is_preview + visibility columns)
    public function previewMaterials()
    {
        return $this->hasMany(StudyMaterial::class, 'course_id')
            ->where('visibility', 'published')
            ->where('is_preview', true)
            ->orderBy('position');
    }

    // FAQs (if table present)
    public function faqs()
    {
        return $this->hasMany(CourseFaq::class)->orderBy('display_order');
    }

    // Batches (upcoming/running generally filtered at query time)
    public function batches()
    {
        return $this->hasMany(Batch::class)->orderBy('start_date');
    }

    public function upcomingBatches()
    {
        return $this->hasMany(Batch::class)
            ->whereIn('status', ['upcoming', 'running'])
            ->orderBy('start_date');
    }

    // Instructors (many-to-many via pivot with display_order)
    public function instructors()
    {
        return $this->belongsToMany(Instructor::class, 'course_instructor_map')
            ->withPivot([
                'role_in_course',
                'display_order',
                'assigned_from',
                'assigned_till',
                'visibility',
            ])
            ->withTimestamps()
            ->orderBy('course_instructor_map.display_order');
    }

    // Enrollments
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }
}
