<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentMcqAnswer extends Model
{
    protected $fillable = ['mcq_id', 'user_id', 'selected_option', 'is_correct'];
}
