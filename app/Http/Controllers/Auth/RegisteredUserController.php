<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\College;
use App\Models\Department;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Support\Facades\Auth;

class RegisteredUserController extends Controller
{
    /**
     * Show registration form
     */
    public function create(): Response
    {
        return Inertia::render('auth/Register', [
            'colleges' => College::select('id', 'name')->get(),
            'departments' => Department::select('id', 'name', 'college_id')->get(),
        ]);
    }

    /**
     * Store user
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'first_name'     => 'required|string|max:200',
            'middle_name'    => 'nullable|string|max:200',
            'last_name'      => 'required|string|max:200',
            'extension_name' => 'nullable|string|max:10',
            'expertise'      => 'nullable|string',
            'college_id'     => 'required|exists:colleges,id',
            'department_id'  => 'required|exists:departments,id',
            'user_type'      => 'required|in:1,2',
            'email'          => 'required|email|unique:users,email',
            'password'       => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            ...$validated,
            'user_type' => (int) $validated['user_type'],
            'password'  => Hash::make($validated['password']),
        ]);

        // Send verification email
        event(new Registered($user));

        Auth::login($user);
        
        return redirect()->route('login')->with('registered', true);
    }
}
