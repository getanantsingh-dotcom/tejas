<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    protected $fillable = ['course_id','subject_name','description','position'];
    protected $casts = ['position'=>'integer'];
    protected $touches = ['course']; // subject अपडेट पर course.updated_at touch

    public function course()   { return $this->belongsTo(Course::class); }

    public function chapters() { return $this->hasMany(Chapter::class,'subject_id')->orderBy('position'); }

    // Optional: subject की सारी topics
    public function topics()
    {
        return $this->hasManyThrough(
            Topic::class,   // final
            Chapter::class, // through
            'subject_id',   // chapters FK
            'chapter_id'    // topics FK
        )->orderBy('position');
    }

    // Scopes
    public function scopeOrdered($q){ return $q->orderBy('position'); }
    public function scopeForCourse($q,$courseId){ return $q->where('course_id',$courseId); }
}
