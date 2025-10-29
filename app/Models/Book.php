<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'title',
        'author',
        'file_path',
        'cover_image',
        'status',
    ];

    // relation
    public function course()
    {
        return $this->belongsTo(\App\Models\Course::class);
    }
}
