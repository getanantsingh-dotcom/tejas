<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;

class CoursesTableSeeder extends Seeder
{
    public function run()
    {
        $courses = ['ADCA', 'DCA', 'CCC'];

        foreach ($courses as $course) {
            Course::create(['name' => $course]);
        }
    }
}
