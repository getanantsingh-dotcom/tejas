<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'student_name',
        'father_name',
        'contact',
        'gender',
        'qualification',
        'address',
    ];

    //Relation with Course Model
    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id');
    }
}
