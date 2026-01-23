<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\AdminController;


// Public routes
Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');
Route::get('/dashboard', function () {
})->middleware(['auth', 'verified', 'redirect.user'])
  ->name('dashboard');


// Admin routes
Route::prefix('admin')->name('admin.')->group(function () {
    // Admin login routes
    Route::get('/login', [AdminController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminController::class, 'login'])->name('login.submit');

    // Admin-only routes (requires admin.auth middleware)
    Route::middleware(['admin.auth'])->group(function () {
        // Dashboard
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

        // Logout
        Route::post('/logout', [AdminController::class, 'logout'])->name('logout');

        // Users page
        Route::get('/users', [AdminController::class, 'users'])->name('users');
        
        // Projects page
        Route::get('/projects', [AdminController::class, 'projects'])->name('projects');

        // Single project page
        Route::get('/projects/{id}', [AdminController::class, 'projectShow'])->name('projects.show');
        Route::get('/admin/users', fn () => User::select(...)->get());
    });
});


// Student routes
Route::middleware(['auth', 'verified'])->prefix('student')->name('student.')->group(function () {

    Route::get('/dashboard', [ProjectController::class, 'dashboard'])
        ->name('dashboard');

    Route::get('/documents', fn () => Inertia::render('Student/Documents'))
        ->name('documents');

    Route::get('/tasks', fn () => Inertia::render('Student/Tasks'))
        ->name('tasks');

    Route::get('/schedule', fn () => Inertia::render('Student/Schedule'))
        ->name('schedule');

    // Project routes
    Route::get('/projects/create', [ProjectController::class, 'create'])
        ->name('projects.create');
    Route::post('/projects', [ProjectController::class, 'store'])
        ->name('projects.store');
});

// Faculty routes
Route::middleware(['auth', 'verified'])->prefix('faculty')->name('faculty.')->group(function () {
    Route::get('/dashboard', fn () => Inertia::render('Faculty/Dashboard'))
        ->name('dashboard');
});

// Other includes
require __DIR__ . '/auth.php';
require __DIR__ . '/settings.php';
