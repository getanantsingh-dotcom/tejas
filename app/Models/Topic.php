<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Topic extends Model
{
    protected $fillable = ['chapter_id','topic_name','description','position'];

    protected $casts = [
        'position' => 'integer',
    ];

    // Topic बदलते ही Chapter का updated_at touch हो
    protected $touches = ['chapter'];

    /**
     * Relations
     */
    public function chapter()
    {
        return $this->belongsTo(Chapter::class);
    }

    public function studyMaterials()
    {
        // table: study_materials, FK: topic_id
        return $this->hasMany(StudyMaterial::class, 'topic_id')->orderBy('position');
    }

    // Backward-compat: अगर तुमने पुराने नाम 'materials' यूज़ किए थे
    public function materials()
    {
        return $this->studyMaterials();
    }

    /**
     * Scopes
     */
    public function scopeOrdered($q)
    {
        return $q->orderBy('position');
    }

    public function scopeForChapter($q, $chapterId)
    {
        return $q->where('chapter_id', $chapterId);
    }

    /**
     * Handy filtered relations (landing पर काम आएँगी)
     */
    public function previewMaterials()
    {
        return $this->studyMaterials()
            ->where('visibility','published')
            ->where('is_preview', true);
    }

    public function publishedMaterials()
    {
        return $this->studyMaterials()->where('visibility','published');
    }

    /**
     * 🔎 Course accessor (NOT an Eloquent relation)
     * - Null-safe chain: topic -> chapter? -> subject? -> course?
     * - N+1 से बचने के लिए query करते समय with(['chapter.subject.course']) लगाएँ।
     */
    public function getCourseAttribute()
    {
        return $this->chapter?->subject?->course;
    }

    // कभी-कभी सिर्फ़ id चाहिए होता है
    public function getCourseIdAttribute(): ?int
    {
        return $this->chapter?->subject?->course?->id;
    }
}
