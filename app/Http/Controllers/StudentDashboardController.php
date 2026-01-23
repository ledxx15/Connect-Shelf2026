<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class StudentDashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Assuming your User model has a relationship 'projects'
        $projects = $user->projects()->select('id', 'title')->get();

        return Inertia::render('Dashboard', [
            'projects' => $projects,
        ]);
    }
}
