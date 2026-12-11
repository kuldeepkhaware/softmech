<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactMessageController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'required|email|max:150',
            'phone' => ['required', 'regex:/^[6-9][0-9]{9}$/'],
            'requirement' => 'required|string|max:100',
            'message' => 'required|string|max:5000',
        ]);

        ContactMessage::create($validated);

        return redirect()
            ->route('contact')
            ->with('success', 'Thank you! Your enquiry has been submitted successfully.');
    }
}
