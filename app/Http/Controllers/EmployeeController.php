<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class EmployeeController extends Controller
{
    public function index()
    {
        return view('employee.dashboard', [
            'employee' => Auth::user(),
        ]);
    }
}
