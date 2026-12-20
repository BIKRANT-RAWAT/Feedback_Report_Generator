<?php

namespace App\Http\Controllers;

use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FeedbackController extends Controller
{
    // Display feedback form
    public function show(Program $program)
    {
        $employee = Auth::user();

        $feedback = $program->feedbacks()
            ->where('user_id', $employee->id)
            ->first();

        return view('employee.feedback', compact(
            'program',
            'employee',
            'feedback'
        ));
    }

    // Save or update feedback
    public function store(Request $request, Program $program)
    {
        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:10'],
            'feedback' => ['required', 'string', 'max:5000'],
        ]);

        $program->feedbacks()->updateOrCreate(
            [
                'user_id' => Auth::id(),
            ],
            [
                'rating' => $validated['rating'],
                'feedback' => $validated['feedback'],
            ]
        );

        return redirect()
            ->route('employee.dashboard')
            ->with('success', 'Your feedback has been submitted successfully.');
    }
}