<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class OnboardingController extends Controller
{
    public function show()
    {
        return Inertia::render('Auth/Onboarding');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'user_type' => 'required|string',
            'expertise' => 'required|string',
            'college' => 'required|string',
            'department' => 'required|string',
        ]);

        $user = Auth::user();



        return match ($user->user_type) {
            'student' => redirect()->route('student.dashboard'),
            'faculty' => redirect()->route('faculty.dashboard'),
            
        };
    }
}
