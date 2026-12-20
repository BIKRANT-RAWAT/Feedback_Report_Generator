<?php

namespace App\Http\Controllers;

use App\Models\Program;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function dashboard()
    {
        $programs = Program::withCount('feedbacks')
            ->latest()
            ->get();

        return view('admin.dashboard', [
            'admin' => Auth::user(),
            'programs' => $programs,
        ]);
    }
}
