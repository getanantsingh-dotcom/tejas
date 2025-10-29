<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class StudyMaterial extends Model
{
    use HasFactory;

    protected $table = 'study_materials';

    protected $fillable = [
        'course_id',
        'topic_id',
        'material_type',
        'title',
        'file_url',
        'pdf_file',
        'description',
        'visibility',
        'is_preview',
        'position',
        'duration_seconds',
    ];

    protected $casts = [
        'is_preview' => 'boolean',
        'position' => 'integer',
        'duration_seconds' => 'integer',
    ];

    // relations
    public function topic()
    {
        return $this->belongsTo(Topic::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    // convenience accessors
    public function getDisplayUrlAttribute()
    {
        // priority: file_url (external video), then pdf_file (local), null
        if (!empty($this->file_url)) {
            return $this->file_url;
        }
        if (!empty($this->pdf_file)) {
            // stored in storage/app/public/...
            return Storage::url($this->pdf_file);
        }
        return null;
    }

    public function getDurationFormattedAttribute()
    {
        if (empty($this->duration_seconds)) return null;
        $m = floor($this->duration_seconds / 60);
        $s = $this->duration_seconds % 60;
        return sprintf('%02d:%02d', $m, $s);
    }

    public function scopePublished($q)
    {
        return $q->where('visibility', 'published');
    }

    public function scopePreview($q)
    {
        return $q->where('is_preview', true)->where('visibility', 'published');
    }
}
