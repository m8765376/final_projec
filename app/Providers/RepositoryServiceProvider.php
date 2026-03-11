<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\SchoolRepository;
use App\Repositories\StudentRepository;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(SchoolRepository::class);
        $this->app->bind(StudentRepository::class);
    }

    public function boot(): void
    {
        //
    }
}
