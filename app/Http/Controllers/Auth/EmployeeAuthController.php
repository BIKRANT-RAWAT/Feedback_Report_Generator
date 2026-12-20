<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class EmployeeAuthController extends Controller
{
    // Display signup page
    public function showSignup()
    {
        return view('auth.signup');
    }

    // Register employee
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'office_id' => [
                'required',
                'string',
                'max:50',
                'unique:users,office_id',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],

            'password' => [
                'required',
                'confirmed',
                Password::min(8),
            ],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'office_id' => $validated['office_id'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => 'employee',
        ]);

        Auth::login($user);

        $request->session()->regenerate();

        return redirect()->route('employee.dashboard')
            ->with('success', 'Your account has been created successfully.');
    }

    // Display login page
    public function showLogin()
    {
        return view('auth.login');
    }

    // Authenticate employee
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'office_id' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $credentials['role'] = 'employee';

        if (Auth::attempt(
            $credentials,
            $request->boolean('remember')
        )) {
            $request->session()->regenerate();

            return redirect()->intended(
                route('employee.dashboard')
            );
        }

        return back()
            ->withErrors([
                'office_id' => 'Invalid office ID or password.',
            ])
            ->onlyInput('office_id');
    }

    // Logout employee
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('success', 'You have logged out successfully.');
    }
}
