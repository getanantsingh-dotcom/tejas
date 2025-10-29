<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admission extends Model
{
    // ✅ Mass Assignment Fix
    protected $fillable = [
        'course_id',
        'course_duration',
        'student_name',
        'father_name',
        'mother_name',
        'dob',
        'gender',
        'contact',
        'aadhar_no',
        'apaar_id',
        'email',
        'qualification',
        'passing_year',
        'address',
        'locality',
        'district',
        'state',
        'pincode',
        'photo',
        'signature',
        'thumb',
        'status',
        'form_number',
        'user_id',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // ✅ Relationship to Student (already added)
    public function student()
    {
        return $this->belongsTo(Student::class, 'user_id', 'id');
    }

    // ✅ Auto-create StudentFee when Admission is created
    protected static function boot()
    {
        parent::boot();

        static::created(function ($admission) {
            // Find the latest FeeMaster for this course
            $feeMaster = \App\Models\FeeMaster::where('course_id', $admission->course_id)
                ->latest('id')
                ->first();

            if ($feeMaster) {
                \App\Models\StudentFee::create([
                    'admission_id' => $admission->id,
                    'course_id'    => $admission->course_id,
                    'total_fee'    => $feeMaster->total_fee,
                    'discount'     => $feeMaster->discount ?? 0,
                    'paid_fee'     => 0,
                    'due_fee'      => $feeMaster->total_fee,
                    'remarks'      => $feeMaster->remarks,
                ]);
            }
        });
    }
}
