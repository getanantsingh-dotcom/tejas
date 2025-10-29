<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_admin',
        'course_id',              // ✅ पहले से मौजूद
        'force_password_change',  // ✅ यह नई field जोड़ी गई
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // ✅ Relationships
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class, 'student_id');
    }

    // ✅ Role Helpers
    public function isAdmin()
    {
        return $this->role === 'admin' || $this->is_admin == 1;
    }

    public function isTeacher()
    {
        return $this->role === 'teacher';
    }

    public function isStudent()
    {
        return $this->role === 'student';
    }

    public function admission()
{
    return $this->hasOne(\App\Models\Admission::class, 'user_id');
}

}
