<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

// Import the required models and Gate
use App\Models\User;
use App\Models\Course;
use Illuminate\Support\Facades\Gate;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap application services.
     */
    public function boot(): void
    {
        // Define a Gate called manage-course
        Gate::define('manage-course', function (User $user, Course $course) {

            // Allow administrators to manage any course
            // Allow regular users to manage only their own courses
            return $user->role === 'admin'
                || $user->id === $course->user_id;

        });
    }
}
