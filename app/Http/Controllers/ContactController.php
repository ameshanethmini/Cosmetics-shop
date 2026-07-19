<?php

namespace App\Http\Controllers;

use App\Mail\ContactFormMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    public function index()
    {
        return view('contact');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:50',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:2000',
        ]);

        $to = config('mail.contact_to', config('mail.from.address'));

        try {
            Mail::to($to)->send(new ContactFormMail(
                $validated['name'],
                $validated['email'],
                $validated['phone'] ?? '',
                $validated['subject'],
                $validated['message']
            ));
            return redirect()->route('contact')->with('success', 'Thank you! Your message has been sent. We will get back to you soon.');
        } catch (\Throwable $e) {
            Log::error('Contact form mail failed: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Sorry, we could not send your message. Please try again or email us directly.');
        }
    }
}
