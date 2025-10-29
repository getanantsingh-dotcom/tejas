<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FeeTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'installment_id',
        'admission_id',
        'course_id',
        'amount_paid',        // changed from amount_paid → consistent
        'payment_date',
        'payment_mode',
        'remarks',
    ];

    public function installment()
    {
        return $this->belongsTo(FeeInstallment::class, 'installment_id');
    }

    public function admission()
    {
        return $this->belongsTo(Admission::class, 'admission_id');
    }

    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id');
    }
}
