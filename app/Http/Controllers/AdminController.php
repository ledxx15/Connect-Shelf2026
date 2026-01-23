<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Project; // Make sure you have a Project model
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;

class AdminController extends Controller
{
    // Show admin login form
    public function showLogin()
    {
        return Inertia::render('Admin/LoginForm');
    }

    // Handle login
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $user = User::where('email', $request->email)
            ->where('user_type', 1) // 1 = admin
            ->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->withErrors(['email' => 'Invalid credentials']);
        }

        session(['admin_user_id' => $user->id]);

        return redirect()->route('admin.dashboard');
    }

    // Handle logout
    public function logout(Request $request)
    {
        $request->session()->forget('admin_user_id');
        return redirect()->route('admin.login');
    }

    // Dashboard page
    public function dashboard(Request $request)
    {
        if (!$request->session()->has('admin_user_id')) {
            return redirect()->route('admin.login');
        }

        $users = User::all();
        $projects = Project::all();

        return Inertia::render('Admin/Dashboard', [
            'totalUsers' => $users->count(),
            'totalProjects' => $projects->count(),
            'users' => $users,
            'projects' => $projects,
        ]);
    }

    // Users page
    public function users(Request $request)
    {
        if (!$request->session()->has('admin_user_id')) {
            return redirect()->route('admin.login');
        }

        $users = User::all();

        return Inertia::render('Admin/Users', [
            'users' => $users,
        ]);
    }

    // Projects page
    public function projects(Request $request)
    {
        if (!$request->session()->has('admin_user_id')) {
            return redirect()->route('admin.login');
        }

        $projects = Project::all();

        return Inertia::render('Admin/Projects', [
            'projects' => $projects,
        ]);
    }

    // Single project page
    public function projectShow(Request $request, $id)
    {
        if (!$request->session()->has('admin_user_id')) {
            return redirect()->route('admin.login');
        }

        $project = Project::findOrFail($id);

        return Inertia::render('Admin/ProjectShow', [
            'project' => $project,
        ]);
    }
    public function index()
{
    return User::select('id', 'first_name','last_name', 'email', 'user_type', 'department_id')->get();
}
}
