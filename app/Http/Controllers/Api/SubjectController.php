<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Exception;

class SubjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $subjects = Subject::all();
            return response()->json($subjects);
        } catch (Exception $e) {
            Log::error('Error fetching subjects: ' . $e->getMessage());
            return response()->json([
                'message' => 'An error occurred while fetching subjects.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:subjects',
            'courses' => 'required|string|max:255',
            // Either a URL string or an uploaded file
            'image' => 'nullable|string|max:500',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $validator->setCustomMessages([
            'name.unique' => 'Subject already exists.',
            'image_file.image' => 'The uploaded file must be an image.',
            'image_file.mimes' => 'The image must be a file of type: jpeg, png, jpg, gif, svg.',
            'image_file.max' => 'The image size should not exceed 2MB.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $imageUrl = null;

            // If user uploaded a file
            if ($request->hasFile('image_file')) {
                $image = $request->file('image_file');
                $filename = uniqid() . '.' . $image->getClientOriginalExtension();
                $path = $image->storeAs('subjects', $filename, 'public');
                $imageUrl = asset('storage/' . $path);
            }
            // Else, if they provided a URL
            elseif ($request->filled('image')) {
                $imageUrl = $request->input('image');
            }

            $subject = Subject::create([
                'name' => $request->input('name'),
                'courses' => $request->input('courses'),
                'image' => $imageUrl,
            ]);

            return response()->json([
                'message' => 'Subject added successfully!',
                'subject' => $subject
            ], 201);

        } catch (Exception $e) {
            Log::error('Error creating subject: ' . $e->getMessage());
            
            return response()->json([
                'message' => 'An error occurred while creating the subject.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Subject $subject)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:subjects,name,' . $subject->id,
            'courses' => 'required|string|max:255',
            'image' => 'nullable|string|max:500',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $validator->setCustomMessages([
            'name.unique' => 'Subject name already exists.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $updateData = [
                'name' => $request->input('name'),
                'courses' => $request->input('courses'),
            ];

            // Handle image update
            if ($request->hasFile('image_file')) {
                $image = $request->file('image_file');
                $filename = uniqid() . '.' . $image->getClientOriginalExtension();
                $path = $image->storeAs('subjects', $filename, 'public');
                $updateData['image'] = asset('storage/' . $path);
            } elseif ($request->filled('image')) {
                $updateData['image'] = $request->input('image');
            }

            $subject->update($updateData);
            
            return response()->json([
                'message' => 'Subject updated successfully!',
                'subject' => $subject
            ], 200);

        } catch (Exception $e) {
            Log::error('Error updating subject: ' . $e->getMessage());
            
            return response()->json([
                'message' => 'An error occurred while updating the subject.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Subject $subject)
    {
        try {
            $subject->delete();
            return response()->json([
                'message' => 'Subject deleted successfully.'
            ], 200);
        } catch (Exception $e) {
            Log::error('Error deleting subject: ' . $e->getMessage());
            
            return response()->json([
                'message' => 'An error occurred while deleting the subject.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Handle the image upload for subjects.
     */
    public function uploadSubjectImage(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $image = $request->file('image');
            $filename = uniqid() . '.' . $image->getClientOriginalExtension();
            $path = $image->storeAs('subjects', $filename, 'public');
            $url = asset('storage/' . $path);

            return response()->json([
                'message' => 'Subject image uploaded successfully',
                'imageUrl' => $url
            ], 200);

        } catch (Exception $e) {
            Log::error('Error uploading subject image: ' . $e->getMessage());
            
            return response()->json([
                'message' => 'An error occurred while uploading the subject image.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
