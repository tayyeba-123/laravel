<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\SubjectController;
use App\Http\Controllers\Api\CourseController;
use App\Http\Controllers\Api\TeacherController;
use App\Http\Controllers\Api\TestimonialController;
use App\Http\Controllers\Api\ContactFormController;

// This route is typically already in the file.
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// API Routes for E-Courses
// GET routes to fetch data
Route::get('/subjects', [SubjectController::class, 'index']);
Route::get('/courses', [CourseController::class, 'index']);
Route::get('/teachers', [TeacherController::class, 'index']);
Route::get('/testimonials', [TestimonialController::class, 'index']);

// POST route to add a new subject
Route::post('/subjects', [SubjectController::class, 'store']);
Route::post('/courses', [CourseController::class, 'store']);
Route::post('/teachers', [TeacherController::class, 'store']);
Route::post('/testimonials', [TestimonialController::class, 'store']);
Route::post('/contact', [ContactFormController::class, 'submit']);

Route::put('/teachers/{teacher}', [TeacherController::class, 'update']);
Route::delete('/teachers/{teacher}', [TeacherController::class, 'destroy']);
Route::put('/subjects/{subject}', [SubjectController::class, 'update']);
Route::delete('/subjects/{subject}', [SubjectController::class, 'destroy']);
Route::put('/courses/{course}', [CourseController::class, 'update']);
Route::delete('/courses/{course}', [CourseController::class, 'destroy']);
Route::put('/testimonials/{testimonial}', [TestimonialController::class, 'update']);
Route::delete('/testimonials/{testimonial}', [TestimonialController::class, 'destroy']);

Route::post('/upload-image', [TestimonialController::class, 'uploadImage']);
// Add this line to your api.php routes
Route::post('/upload-subject-image', [SubjectController::class, 'uploadSubjectImage']);
Route::post('/upload-course-image', [CourseController::class, 'uploadCourseImage']);
Route::post('/upload-teacher-image', [TeacherController::class, 'uploadTeacherImage']);