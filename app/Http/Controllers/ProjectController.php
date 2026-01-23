<?php

namespace App\Http\Controllers;

use App\Models\College;
use App\Models\Department;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;
use App\Models\Keyword;


class ProjectController extends Controller
{
    /**
     * Show the student dashboard with user's projects.
     */
    public function dashboard()
    {
        $projects = Project::where('user_id', Auth::id())->get();

        return Inertia::render('Student/Dashboard', [
            'projects' => $projects,
        ]);
    }

    /**
     * Show the form for creating a new project.
     */
    public function create()
    {
        return Inertia::render('projects/Create', [
            'colleges' => College::select('id', 'name')->get(),
            'departments' => Department::select('id', 'name', 'college_id')->get(),
        ]);
    }

    /**
     * Store a newly created project in storage.
     */
    public function store(Request $request): RedirectResponse
{
    $validated = $request->validate([
        'title'         => 'required|string|max:250',
        'abstract'      => 'required|string',
        'project_type'  => 'required|in:Thesis,Capstone',
        'researchers'   => 'required|string|max:255',
        'department_id' => 'required|exists:departments,id',
        'college_id'    => 'required|exists:colleges,id',
        'academic_year' => 'required|string|max:10',
        'start_date'    => 'required|date',
        'end_date'      => 'nullable|date|after_or_equal:start_date',
        'status'        => 'nullable|in:Ongoing,Completed',
        'invited_emails' => 'nullable|array',
        'invited_emails.*' => 'email',
        'keywords'      => 'nullable|string', // Accept as string input (comma separated)
    ]);

    $validated['status'] = $validated['status'] ?? 'Ongoing';
    $validated['user_id'] = Auth::id();

    // Remove keywords from validated before saving Project
    $keywordsString = $validated['keywords'] ?? null;
    unset($validated['keywords']);

    // Create project
    $project = Project::create($validated);

    // Store keywords in keywords table
    if ($keywordsString) {
        // Split keywords by comma, trim spaces
        $keywords = array_map('trim', explode(',', $keywordsString));
        
        foreach ($keywords as $keyword) {
            if ($keyword !== '') {
                Keyword::create([
                    'project_id' => $project->id,
                    'keyword' => $keyword,
                ]);
            }
        }
    }

    return redirect()->route('student.dashboard')->with('success', 'Project created successfully.');
}
}
