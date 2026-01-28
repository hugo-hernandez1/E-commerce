<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactMail;

class ContactController extends Controller
{
    public function sendContactEmail(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone_number' => 'required|string|max:20',
            'country_code' => 'required|string|max:10',
            'message' => 'required|string|max:1000',
        ]);

        Mail::to('fumandoAndo@example.com')->send(new ContactMail($request->all()));

        return redirect('/')->with('success', 'Your message has been sent successfully!');
    }
}
