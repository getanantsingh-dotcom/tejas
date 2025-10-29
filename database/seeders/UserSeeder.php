<?php

namespace Database\Seeders; // ← PSR-4 compliance ke liye

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Admin
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'email_verified_at' => now(),
            'password' => Hash::make('admin123'),
            'remember_token' => Str::random(10),
            'is_admin' => 1,
            'role' => 'admin',
        ]);

        // Teacher
        User::create([
            'name' => 'Teacher User',
            'email' => 'teacher@example.com',
            'email_verified_at' => now(),
            'password' => Hash::make('teacher123'),
            'remember_token' => Str::random(10),
            'is_admin' => 0,
            'role' => 'teacher',
        ]);

        // Student
        User::create([
            'name' => 'Student User',
            'email' => 'student@example.com',
            'email_verified_at' => now(),
            'password' => Hash::make('student123'),
            'remember_token' => Str::random(10),
            'is_admin' => 0,
            'role' => 'student',
        ]);
    }
}
