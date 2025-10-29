<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string',
        ]);

        // Create contact
        $contact = Contact::create($validated);

        return response()->json([
            'message' => 'Your message has been submitted successfully!',
            'contact' => $contact
        ], 201);
    }
}
