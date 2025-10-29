<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    use HasFactory;

    protected $fillable = [
        'admission_id', 'feedback', 'rating', 'status'
    ];

    public function admission()
    {
        return $this->belongsTo(Admission::class);
    }

    // ✅ Helper relations (no DB changes)
    public function getStudentNameAttribute()
    {
        return $this->admission->student_name ?? $this->admission->user->name ?? '—';
    }

    public function getCourseNameAttribute()
    {
        return $this->admission->course->name ?? '—';
    }

    public function getPhotoUrlAttribute()
    {
        return $this->admission->photo
            ? asset('storage/'.$this->admission->photo)
            : asset('images/default-avatar.png');
    }
}
