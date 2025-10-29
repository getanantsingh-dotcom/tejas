<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentFee extends Model
{
    use HasFactory;

    protected $table = 'student_fees'; // correct table name

    protected $fillable = [
        'admission_id',
        'course_id',
        'total_fee',
        'discount',
        'remarks',
        'paid_fee',
        'due_fee'
    ];

    public function admission()
    {
        return $this->belongsTo(Admission::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    // ✅ Relation fix
    public function installments()
    {
        return $this->hasMany(FeeInstallment::class, 'student_fee_id', 'id');
    }
}
