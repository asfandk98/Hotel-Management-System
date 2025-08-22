<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function show()
    {
        return view('pages.contact');
    }

    public function send(Request $request)
{
    $request->validate([
        'name'    => 'required|string|max:255',
        'email'   => 'required|email',
         'user_message' => $request->message,
    ]);

    $data = [
        'name'    => $request->name,
        'email'   => $request->email,
        'user_message' => $request->message,
    ];

    $adminEmails = ['info@southtravels.com', 'it.live@southtravels.com'];

    try {
        foreach ($adminEmails as $adminEmail) {
          Mail::send('admin.emails.contact', $data, function ($message) use ($adminEmails, $data) {
    $message->to($adminEmails)
            ->subject('New Contact Inquiry from ' . $data['name']);
});
        }

        Mail::send('emails.user-confirmation', $data, function ($message) use ($data) {
            $message->to($data['email'])
                    ->subject('Thanks for contacting South Travels');
        });

        return back()->with('success', 'Thanks for your inquiry! Confirmation sent to your email.');

    } catch (\Exception $e) {
        \Log::error('Contact form email failed: ' . $e->getMessage());

        // Return error with message visible on frontend
        return back()->with('error', 'Error sending email: ' . $e->getMessage());
    }
}
}
