<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // No services are required for this database-free assignment.
    }

    public function boot(): void
    {
        // Application boot hooks can be added here later.
    }
}
