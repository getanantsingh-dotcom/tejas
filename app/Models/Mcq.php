<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mcq extends Model
{
    protected $fillable = ['course_id', 'question', 'option_a', 'option_b', 'option_c', 'option_d', 'correct_option','set_number',];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
