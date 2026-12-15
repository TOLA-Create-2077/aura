<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    // Show Contact page
    public function index()
    {
        return view('contact');
    }

    // Save contact data into database and send styled HTML email alert
    public function store(Request $request)
    {
        // Validate form input
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:2000',
        ]);

        // 1. Save data into the database (contacts table)
        DB::table('contacts')->insert([
            'name'       => $validated['name'],
            'email'      => $validated['email'],
            'subject'    => $validated['subject'],
            'message'    => $validated['message'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 2. Send styled HTML email notification to admin
        try {
            $adminEmail = 'sales@auracambodia.asia'; // Admin email address
            $domainName = $request->getHttpHost();
            $contact    = (object) $validated;
            
            // Your Cloudinary public logo URL
            $logoUrl    = 'https://res.cloudinary.com/asi1shqr/image/upload/v1789053080/logo.png';

            Mail::send('emails.contact', compact('contact', 'domainName', 'logoUrl'), function ($message) use ($adminEmail, $contact) {
                $message->to($adminEmail)
                        ->subject('Contact Inquiry: ' . $contact->subject);
            });
        } catch (\Exception $e) {
            // Fail silently if mail server encounters an error
        }

        return back()->with('success', 'Your message has been successfully sent!');
    }
}