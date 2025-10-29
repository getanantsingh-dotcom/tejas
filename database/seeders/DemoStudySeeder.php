<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\{Course, Subject, Chapter, Topic, StudyMaterial, User, Enrollment};

class DemoStudySeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(['email'=>'admin@example.com'],[
            'name'=>'Admin', 'password'=>bcrypt('password'), 'role'=>'admin'
        ]);
        $student = User::firstOrCreate(['email'=>'student@example.com'],[
            'name'=>'Student', 'password'=>bcrypt('password'), 'role'=>'student'
        ]);

        $course = Course::first() ?? Course::create(['course_name' => 'Demo Course']);
        Enrollment::firstOrCreate(['student_id'=>$student->id,'course_id'=>$course->id]);

        $subject = Subject::create(['course_id'=>$course->id,'subject_name'=>'Intro','position'=>1]);
        $chapter = Chapter::create(['subject_id'=>$subject->id,'chapter_name'=>'Basics','position'=>1]);
        $topic   = Topic::create(['chapter_id'=>$chapter->id,'topic_name'=>'What is X?','position'=>1]);

        StudyMaterial::create([
            'topic_id'=>$topic->id, 'material_type'=>'video',
            'title'=>'Demo Video', 'file_url'=>'https://www.youtube.com/embed/dQw4w9WgXcQ',
            'visibility'=>'published','position'=>1
        ]);

        StudyMaterial::create([
            'topic_id'=>$topic->id, 'material_type'=>'pdf',
            'title'=>'Demo Notes', 'file_url'=>'/storage/notes/demo.pdf',
            'visibility'=>'published','position'=>2
        ]);
    }
}
