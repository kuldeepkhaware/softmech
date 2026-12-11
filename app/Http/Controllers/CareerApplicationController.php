<?php

namespace App\Http\Controllers;

use App\Models\CareerApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class CareerApplicationController extends Controller
{
    public function store(Request $request)
    {
        // Validate candidate information
        $validated = $request->validate([

            // Personal Information
            'full_name' => 'required|string|max:150',
            'email' => 'required|email|max:150',
            'mobile' => 'required|digits:10',
            'dob' => 'nullable|date|before:today',
            'gender' => [
                'nullable',
                Rule::in(['Male', 'Female', 'Other', 'Prefer not to say'])
            ],
            'city' => 'nullable|string|max:100',
            'address' => 'nullable|string|max:1000',

            // Professional Information
            'position' => 'required|string|max:150',
            'experience' => [
                'required',
                Rule::in([
                    'Fresher',
                    '0–1 Year',
                    '1–3 Years',
                    '3–5 Years',
                    '5–8 Years',
                    '8+ Years'
                ])
            ],

            'company' => 'nullable|string|max:150',
            'designation' => 'nullable|string|max:150',
            'current_ctc' => 'nullable|numeric|min:0|max:99999999',
            'expected_ctc' => 'required|numeric|min:0|max:99999999',
            'notice_period' => 'nullable|string|max:50',
            'linkedin' => 'nullable|url|max:255',

            // Education Information
            'qualification' => 'required|string|max:100',
            'university' => 'nullable|string|max:200',
            'passing_year' => 'nullable|integer|min:1970|max:' . date('Y'),

            // Resume
            'resume' => 'required|file|mimes:pdf,doc,docx|max:5120',

            // Additional Information
            'message' => 'nullable|string|max:3000',

            // Consent
            'consent' => 'accepted',
        ]);

        // Upload resume to private storage
        $resume = $request->file('resume');

        $resumePath = $resume->store('career-resumes', 'local');

        try {

            // Save application in database
            CareerApplication::create([

                'full_name' => $validated['full_name'],
                'email' => $validated['email'],
                'mobile' => $validated['mobile'],
                'dob' => $validated['dob'] ?? null,
                'gender' => $validated['gender'] ?? null,
                'city' => $validated['city'] ?? null,
                'address' => $validated['address'] ?? null,

                'position' => $validated['position'],
                'experience' => $validated['experience'],
                'company' => $validated['company'] ?? null,
                'designation' => $validated['designation'] ?? null,
                'current_ctc' => $validated['current_ctc'] ?? null,
                'expected_ctc' => $validated['expected_ctc'],
                'notice_period' => $validated['notice_period'] ?? null,
                'linkedin' => $validated['linkedin'] ?? null,

                'qualification' => $validated['qualification'],
                'university' => $validated['university'] ?? null,
                'passing_year' => $validated['passing_year'] ?? null,

                'resume_path' => $resumePath,
                'resume_original_name' => $resume->getClientOriginalName(),

                'message' => $validated['message'] ?? null,

            ]);

        } catch (\Throwable $e) {

            // Delete uploaded file if database insertion fails
            Storage::disk('local')->delete($resumePath);

            report($e);

            return back()
                ->withInput()
                ->with('error', 'Unable to submit application. Please try again.');
        }

        return redirect()
            ->route('careers')
            ->with('success', 'Your application has been submitted successfully!');
    }
}
