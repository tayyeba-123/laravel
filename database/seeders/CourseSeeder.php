<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\Course;
use App\Models\Testimonial;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Subjects
        $webDesign = Subject::create(['name' => 'Web Design']);
        $appDesign = Subject::create(['name' => 'Apps Design']);
        $marketing = Subject::create(['name' => 'Marketing']);

        // Create Teachers
        $teacher1 = Teacher::create([
            'name' => 'John Doe',
            'title' => 'Web Developer',
            'image' => 'img/team-1.jpg'
        ]);
        $teacher2 = Teacher::create([
            'name' => 'Jane Smith',
            'title' => 'UX/UI Designer',
            'image' => 'img/team-2.jpg'
        ]);

        // Create Courses
        Course::create([
            'title' => 'HTML & CSS Fundamentals',
            'description' => 'A comprehensive guide to building responsive web pages with HTML and CSS.',
            'image' => 'img/course-1.jpg',
            'subject_id' => $webDesign->id,
            'teacher_id' => $teacher1->id,
        ]);
        Course::create([
            'title' => 'JavaScript for Beginners',
            'description' => 'Learn the fundamentals of JavaScript and build your first dynamic web application.',
            'image' => 'img/course-2.jpg',
            'subject_id' => $webDesign->id,
            'teacher_id' => $teacher1->id,
        ]);
        Course::create([
            'title' => 'Mobile App Prototyping',
            'description' => 'Create beautiful and functional prototypes for mobile applications using modern tools.',
            'image' => 'img/course-3.jpg',
            'subject_id' => $appDesign->id,
            'teacher_id' => $teacher2->id,
        ]);

        // Create Testimonials
        Testimonial::create([
            'client_name' => 'Client Name 1',
            'profession' => 'Profession',
            'content' => 'Dolor eirmod diam stet kasd sed. Aliqu rebum est eos. Rebum elitr dolore et eos labore...',
            'image' => 'img/testimonial-1.jpg'
        ]);
        Testimonial::create([
            'client_name' => 'Client Name 2',
            'profession' => 'Profession',
            'content' => 'Dolor eirmod diam stet kasd sed. Aliqu rebum est eos. Rebum elitr dolore et eos labore...',
            'image' => 'img/testimonial-2.jpg'
        ]);
    }
}