<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAuthController extends Controller
{
    // Display admin login page
    public function showLogin()
    {
        if (Auth::check()) {
            if (Auth::user()->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            abort(403, 'Employee accounts cannot access admin login.');
        }

        return view('auth.admin-login');
    }

    // Authenticate admin
    public function login(Request $request)
    {
        if (Auth::check()) {
            if (Auth::user()->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            abort(403, 'Employee accounts cannot access admin login.');
        }

        $credentials = $request->validate([
            'office_id' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $credentials['role'] = 'admin';

        if (Auth::attempt(
            $credentials,
            $request->boolean('remember')
        )) {
            $request->session()->regenerate();

            return redirect()->intended(
                route('admin.dashboard')
            );
        }

        return back()
            ->withErrors([
                'office_id' => 'Invalid administrator ID or password.',
            ])
            ->onlyInput('office_id');
    }
}
