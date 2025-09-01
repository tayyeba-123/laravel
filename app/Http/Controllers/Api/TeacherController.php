<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Exception;

class TeacherController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $teachers = Teacher::all();
        return response()->json($teachers);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       $validator = Validator::make($request->all(), [
    'name' => 'required|string|max:255',
    'designation' => 'required|string|max:255|unique:teachers,designation',
    'image' => 'nullable|string|max:255',
]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        try {
            $teacher = Teacher::create($request->all());
            return response()->json($teacher, 201);
        } catch (Exception $e) {
            \Log::error('Error creating teacher: ' . $e->getMessage());
            
            return response()->json([
                'message' => 'An error occurred while creating the teacher.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Teacher $teacher)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'designation' => 'required|string|max:255',
            'image' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        try {
            $teacher->update($request->all());
            return response()->json($teacher, 200);
        } catch (Exception $e) {
            \Log::error('Error updating teacher: ' . $e->getMessage());
            
            return response()->json([
                'message' => 'An error occurred while updating the teacher.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Teacher $teacher)
    {
        try {
            $teacher->delete();
            return response()->json(['message' => 'Teacher deleted successfully.'], 200);
        } catch (Exception $e) {
            \Log::error('Error deleting teacher: ' . $e->getMessage());
            
            return response()->json([
                'message' => 'An error occurred while deleting the teacher.',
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
                $path = $image->storeAs('images/teachers', $filename, 'public');
                $imageUrl = asset('storage/' . $path);
                
                return response()->json([
                    'message' => 'Teacher image uploaded successfully',
                    'imageUrl' => $imageUrl
                ], 200);
            }
            
            return response()->json(['message' => 'No image file found'], 400);
            
        } catch (Exception $e) {
            \Log::error('Error uploading teacher image: ' . $e->getMessage());
            return response()->json([
                'message' => 'Failed to upload teacher image',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}

