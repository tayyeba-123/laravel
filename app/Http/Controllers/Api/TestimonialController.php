<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage; // Import the Storage facade
use Illuminate\Support\Facades\Log;
use Exception;
use Illuminate\Http\JsonResponse;

class TestimonialController extends Controller
{
    /**
     * Display a listing of the testimonials.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(): JsonResponse
    {
        try {
            $testimonials = Testimonial::all();
            return response()->json($testimonials);
        } catch (Exception $e) {
            Log::error('Error fetching testimonials: ' . $e->getMessage());
            return response()->json([
                'message' => 'An error occurred while fetching testimonials.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified testimonial.
     *
     * @param  \App\Models\Testimonial  $testimonial
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(Testimonial $testimonial): JsonResponse
    {
        try {
            return response()->json($testimonial);
        } catch (Exception $e) {
            Log::error('Error fetching testimonial: ' . $e->getMessage());
            return response()->json([
                'message' => 'An error occurred while fetching the testimonial.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created testimonial in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
   public function store(Request $request): JsonResponse
{
    $validator = Validator::make($request->all(), [
        'client_name' => 'required|string|max:255',
        'profession'  => 'required|string|max:255',
        'content'     => 'required|string',
        // Either a URL string or an uploaded file
        'image'       => 'nullable|string|max:500',
        'image_file'  => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'message' => 'Validation failed',
            'errors'  => $validator->errors()
        ], 422);
    }

    try {
        $imageUrl = null;

        // If user uploaded a file
        if ($request->hasFile('image_file')) {
            $image     = $request->file('image_file');
            $filename  = uniqid() . '.' . $image->getClientOriginalExtension();
            $path      = $image->storeAs('testimonials', $filename, 'public');
            $imageUrl  = asset('storage/' . $path);
        }
        // Else, if they provided a URL
        elseif ($request->filled('image')) {
            $imageUrl = $request->input('image');
        }

        $testimonial = Testimonial::create([
            'client_name' => $request->input('client_name'),
            'profession'  => $request->input('profession'),
            'content'     => $request->input('content'),
            'image'       => $imageUrl,
        ]);

        return response()->json($testimonial, 201);

    } catch (Exception $e) {
        Log::error('Error creating testimonial: ' . $e->getMessage());

        return response()->json([
            'message' => 'An error occurred while creating the testimonial.',
            'error'   => $e->getMessage()
        ], 500);
    }
}


    /**
     * Update the specified testimonial in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Testimonial  $testimonial
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, Testimonial $testimonial): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'client_name' => 'required|string|max:255',
            'profession' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|string|max:500', // Allow updating with a new URL or null
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $testimonial->update($request->all());
            
            // Refresh the model to get the updated data
            $testimonial->refresh();
            
            return response()->json($testimonial);
        } catch (Exception $e) {
            Log::error('Error updating testimonial: ' . $e->getMessage());
            
            return response()->json([
                'message' => 'An error occurred while updating the testimonial.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified testimonial from storage.
     *
     * @param  \App\Models\Testimonial  $testimonial
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(Testimonial $testimonial): JsonResponse
    {
        try {
            $testimonial->delete();
            
            return response()->json([
                'message' => 'Testimonial deleted successfully'
            ]);
        } catch (Exception $e) {
            Log::error('Error deleting testimonial: ' . $e->getMessage());
            
            return response()->json([
                'message' => 'An error occurred while deleting the testimonial.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Handle the image upload.
     */
    public function uploadImage(Request $request)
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
            $path = $image->storeAs('testimonials', $filename, 'public');
            $url = asset('storage/' . $path);

            return response()->json([
                'message' => 'Image uploaded successfully',
                'imageUrl' => $url
            ], 200);

        } catch (Exception $e) {
            Log::error('Error uploading image: ' . $e->getMessage());
            
            return response()->json([
                'message' => 'An error occurred while uploading the image.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
