<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Progress extends Model
{
    protected $table = 'progress';
    protected $fillable = ['student_id','material_id','status','completed_at'];

    public function user() { return $this->belongsTo(User::class, 'student_id'); }
    public function material() { return $this->belongsTo(StudyMaterial::class, 'material_id'); }
}
