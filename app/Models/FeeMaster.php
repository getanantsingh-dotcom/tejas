<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FeeMaster extends Model
{
    use HasFactory;

    protected $table = 'fees_master';

    protected $fillable = [
        'course_id',
        'total_fee',
        'installment_type',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
