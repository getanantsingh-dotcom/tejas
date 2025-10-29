<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Chapter extends Model
{
    protected $fillable = [
        'subject_id',
        'chapter_name',
        'description',
        'position',
    ];

    protected $casts = [
        'position' => 'integer',
    ];

    // जब Chapter update/delete होता है तो Subject का updated_at भी बदल जाए
    protected $touches = ['subject'];

    /**
     * Relations
     */

    // ➤ Parent Subject
    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    // ➤ Child Topics (Ordered by position)
    public function topics()
    {
        return $this->hasMany(Topic::class, 'chapter_id')->orderBy('position');
    }

    // ➤ Study Materials (through topics)
    public function studyMaterials()
    {
        return $this->hasManyThrough(
            StudyMaterial::class,
            Topic::class,
            'chapter_id', // Foreign key on topics
            'topic_id'    // Foreign key on study_materials
        )->orderBy('position');
    }

    /**
     * Query Scopes
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('position');
    }

    public function scopeForSubject($query, $subjectId)
    {
        return $query->where('subject_id', $subjectId);
    }
}
