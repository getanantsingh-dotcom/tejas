<?php // app/Models/CourseFaq.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseFaq extends Model
{
    protected $guarded = [];
    public function course() { return $this->belongsTo(Course::class); }
}
