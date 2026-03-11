<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BranchAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        if ($user->hasRole('super_admin') || $user->hasRole('school_admin')) {
            return $next($request);
        }

        if (!$user->branch_id) {
            abort(403, 'You are not assigned to any branch.');
        }

        $branch = $user->branch;
        if (!$branch || $branch->status !== 'active') {
            abort(403, 'Your branch is not active.');
        }

        view()->share('currentBranch', $branch);

        return $next($request);
    }
}
