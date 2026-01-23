<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Check if admin is logged in
        if (!$request->session()->has('admin_user_id')) {
            return redirect()->route('admin.login');
        }

        return $next($request);
    }
}
