<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FeeInstallment extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_fee_id',
        'installment_no',
        'installment_amount',   // ✅ सही column
        'due_date',
        'status',
        'payment_date',
        'payment_mode',
        'remarks',
    ];

    public function studentFee()
    {
        return $this->belongsTo(StudentFee::class);
    }

    public function transactions()
    {
        return $this->hasMany(FeeTransaction::class, 'installment_id');
    }
}
