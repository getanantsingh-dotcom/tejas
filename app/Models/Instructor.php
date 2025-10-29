<?php // app/Models/Instructor.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Instructor extends Model
{
    protected $guarded = [];
    public function courses()
    {
        return $this->belongsToMany(Course::class, 'course_instructor_map')
            ->withPivot(['role_in_course','display_order']);
    }
}
