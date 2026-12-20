<?php

namespace App\Http\Controllers;

use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProgramController extends Controller
{
    // Display all programs to employees
    public function index()
    {
        $programs = Program::withExists([
            'feedbacks as has_submitted_feedback' => function ($query) {
                $query->where('user_id', Auth::id());
            }
        ])
        ->latest()
        ->get();

        return view('employee.programs', compact('programs'));
    }

    // Display program creation page to admin
    public function create()
    {
        return view('admin.create-program');
    }

    // Save a new program
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
        ]);

        Program::create([
            'name' => $validated['name'],
            'description' => $validated['description'],
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Program created successfully.');
    }

    
    // Display program details and all submitted feedback to admin
public function showAdmin(Program $program)
{
    $program->load([
        'feedbacks' => function ($query) {
            $query->with('user')->latest();
        },
        'reports' => function ($query) {
            $query->with('generator')->latest();
        },
    ]);

    $program->loadCount('feedbacks');
    $program->loadAvg('feedbacks', 'rating');

    return view('admin.program-details', compact('program'));
}

    // Temporary employee feedback page
    public function showEmployee(Program $program)
    {
        return view('employee.feedback-placeholder', compact('program'));
    }
}
