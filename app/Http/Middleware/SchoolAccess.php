<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SchoolAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        // Super admins can access everything
        if ($user->hasRole('super_admin')) {
            return $next($request);
        }

        // Check if user belongs to a school
        if (!$user->school_id) {
            abort(403, 'You are not assigned to any school.');
        }

        // Check if the school is active
        $school = $user->school;
        if (!$school || !$school->isActive()) {
            abort(403, 'Your school account is not active.');
        }

        // Share school data with all views
        view()->share('currentSchool', $school);

        return $next($request);
    }
}
