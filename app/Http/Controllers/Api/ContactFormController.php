<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Models\ContactMessage;

class ContactFormController extends Controller
{
    public function submit(Request $request)
    {
        // 1. Validate the incoming request data
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        try {
            // 2. Save to database
            ContactMessage::create($validatedData);

            // 3. Send email to admin (you)
            Mail::html("
                <h2>New Contact Form Submission</h2>
                <p><strong>Name:</strong> {$validatedData['name']}</p>
                <p><strong>Email:</strong> {$validatedData['email']}</p>
                <p><strong>Subject:</strong> {$validatedData['subject']}</p>
                <p><strong>Message:</strong></p>
                <p>{$validatedData['message']}</p>
            ", function ($message) use ($validatedData) {
                $message->to('tayyebaarif.codeblue@gmail.com')
                        ->from('tayyebaarif.codeblue@gmail.com')
                        ->subject('New Contact: ' . $validatedData['subject']);
            });

            // 4. Send confirmation email to user
            Mail::html("
                <h2>Thank You for Contacting Us!</h2>
                <p>Dear {$validatedData['name']},</p>
                <p>We have received your message regarding \"{$validatedData['subject']}\" and will get back to you soon.</p>
                <p>Best regards,<br>ECOURSES Team</p>
            ", function ($message) use ($validatedData) {
                $message->to($validatedData['email'])
                        ->from('tayyebaarif.codeblue@gmail.com')
                        ->subject('Thank you for contacting ECOURSES');
            });

            return response()->json([
                'message' => 'Your message has been sent successfully!'
            ], 200);

        } catch (\Exception $e) {
            \Log::error('Contact form error: ' . $e->getMessage());
            
            return response()->json([
                'error' => 'Failed to send message. Please try again later.',
                'details' => $e->getMessage()
            ], 500);
        }
    }
}