<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Exception;
use Illuminate\Support\Facades\Log;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $courses = Course::all();
        return response()->json($courses);
    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
{
    $validator = Validator::make($request->all(), [
        'Name' => 'required|string|max:255|unique:courses,Name', // Added unique rule
        'students' => 'required|integer|min:0',
        'image' => 'required|string|max:500',
        'rating' => 'required|numeric|min:0|max:5',
        'price' => 'required|integer|min:0',
        'duration' => 'required|string|max:100',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'message' => 'Validation failed',
            'errors' => $validator->errors()
        ], 422);
    }
        
        try {
            $course = Course::create([
                'Name' => $request->Name,
                'students' => $request->students,
                'image' => $request->image,
                'rating' => $request->rating,
                'price' => $request->price,
                'duration' => $request->duration,
                'reviews' => $request->reviews ?? 0, // Default to 0 if not provided
            ]);

            return response()->json([
                'message' => 'Course created successfully',
                'course' => $course
            ], 201);

        } catch (Exception $e) {
            Log::error('Error creating course: ' . $e->getMessage());
            
            return response()->json([
                'message' => 'An error occurred while creating the course.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Course $course)
{
    $validator = Validator::make($request->all(), [
        'Name' => 'required|string|max:255|unique:courses,Name,' . $course->id,
        'students' => 'required|integer|min:0',
        'image' => 'required|string|max:500',
        'rating' => 'required|numeric|min:0|max:5',
        'price' => 'required|integer|min:0',
        'duration' => 'required|string|max:100',
    ]);
        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $course->update([
                'Name' => $request->Name,
                'students' => $request->students,
                'image' => $request->image,
                'rating' => $request->rating,
                'price' => $request->price,
                'duration' => $request->duration,
                'reviews' => $request->reviews ?? $course->reviews,
            ]);

            return response()->json([
                'message' => 'Course updated successfully',
                'course' => $course
            ], 200);

        } catch (Exception $e) {
            Log::error('Error updating course: ' . $e->getMessage());
            
            return response()->json([
                'message' => 'An error occurred while updating the course.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Course $course)
    {
        try {
            $course->delete();
            return response()->json([
                'message' => 'Course deleted successfully'
            ], 200);

        } catch (Exception $e) {
            Log::error('Error deleting course: ' . $e->getMessage());
            
            return response()->json([
                'message' => 'An error occurred while deleting the course.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function uploadImage(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Invalid image file',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $filename = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $path = $image->storeAs('images', $filename, 'public');
                $imageUrl = asset('storage/' . $path);
                
                return response()->json([
                    'message' => 'Image uploaded successfully',
                    'imageUrl' => $imageUrl
                ], 200);
            }
            
            return response()->json(['message' => 'No image file found'], 400);
            
        } catch (Exception $e) {
            Log::error('Error uploading image: ' . $e->getMessage());
            return response()->json([
                'message' => 'Failed to upload image',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}