<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Carbon;

class Enrollment extends Model
{
    use HasFactory;

    protected $table = 'enrollments';

    protected $fillable = [
        'student_id',
        'course_id',
        'enrolled_at',
        'expiry_date',
        'progress_percent',
        'payment_status',      // 'pending' | 'paid' | 'failed' | 'refunded'
        'payment_mode',        // 'cash' | 'upi' | 'card' | 'online'
        'transaction_id',
        'amount_paid',
        'certificate_issued',  // boolean
    ];

    protected $casts = [
        'enrolled_at'       => 'datetime',
        'expiry_date'       => 'datetime',
        'progress_percent'  => 'integer',
        'amount_paid'       => 'decimal:2',
        'certificate_issued'=> 'boolean',
    ];

    /**
     * 🔗 Relationships
     */

    // ➤ Enrolled Student
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    // ➤ Linked Course
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    // ➤ Optional: Study progress relation
    public function progress()
    {
        return $this->hasOne(Progress::class, 'enrollment_id');
    }

    // ➤ Optional: Fee transactions mapping (if fee_transactions table exists)
    public function transactions()
    {
        return $this->hasMany(FeeTransaction::class, 'enrollment_id');
    }

    /**
     * ⚙️ Query Scopes
     */

    // केवल active enrollments (expiry_date future में या null)
    public function scopeActive($query)
    {
        return $query->where(function ($q) {
            $q->whereNull('expiry_date')->orWhere('expiry_date', '>', now());
        })->where('payment_status', 'paid');
    }

    // Expired enrollments
    public function scopeExpired($query)
    {
        return $query->whereNotNull('expiry_date')->where('expiry_date', '<', now());
    }

    // किसी विशेष course के लिए
    public function scopeForCourse($query, $courseId)
    {
        return $query->where('course_id', $courseId);
    }

    // किसी विशेष student के लिए
    public function scopeForStudent($query, $studentId)
    {
        return $query->where('student_id', $studentId);
    }

    /**
     * 🧩 Accessors / Helpers
     */

    // Enrollment status (active / expired / pending)
    public function getStatusAttribute(): string
    {
        if ($this->payment_status !== 'paid') {
            return ucfirst($this->payment_status ?? 'pending');
        }

        if ($this->expiry_date && $this->expiry_date->isPast()) {
            return 'Expired';
        }

        return 'Active';
    }

    // बचे हुए दिन
    public function getDaysLeftAttribute(): ?int
    {
        if (!$this->expiry_date) return null;
        return now()->diffInDays($this->expiry_date, false);
    }

    // Progress formatted (e.g. “75% Complete”)
    public function getProgressLabelAttribute(): string
    {
        return $this->progress_percent ? "{$this->progress_percent}%" : '0%';
    }

    // Enrollment expired है या नहीं (boolean)
    public function getIsExpiredAttribute(): bool
    {
        return $this->expiry_date && $this->expiry_date->isPast();
    }

    // Valid certificate availability
    public function getCanDownloadCertificateAttribute(): bool
    {
        return $this->certificate_issued && !$this->is_expired;
    }
}
