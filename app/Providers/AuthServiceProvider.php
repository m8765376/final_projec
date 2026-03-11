<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [];

    public function boot(): void
    {
        // Super admin can do everything
        Gate::before(function ($user, $ability) {
            if ($user->hasRole('super_admin')) {
                return true;
            }
        });

        Gate::define('manage-school', function ($user, $school = null) {
            if ($user->hasRole('school_admin')) {
                return $school ? $user->school_id === $school->id : true;
            }
            return false;
        });

        Gate::define('manage-branch', function ($user, $branch = null) {
            if ($user->hasRole('branch_manager')) {
                return $branch ? $user->branch_id === $branch->id : true;
            }
            return $user->hasRole('school_admin');
        });

        Gate::define('manage-students', function ($user) {
            return $user->hasAnyRole(['school_admin', 'branch_manager', 'teacher']);
        });

        Gate::define('view-grades', function ($user) {
            return $user->hasAnyRole(['school_admin', 'branch_manager', 'teacher', 'student', 'parent']);
        });

        Gate::define('manage-grades', function ($user) {
            return $user->hasAnyRole(['school_admin', 'teacher']);
        });
    }
}
